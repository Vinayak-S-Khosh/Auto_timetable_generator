<?php
session_start();
require '../php/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    header("Location: ../login/login_hod.php");
    exit();
}

include '../partials/navbar.php';
$hod_department = $_SESSION['department'] ?? '';
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
$periods = [
    '1' => '9:00 – 10:00',
    '2' => '10:15 – 11:15',
    '3' => '11:20 – 12:20',
    '4' => '1:05 – 2:00',
    '5' => '2:05 – 3:00'
];

$selected_semester = $_POST['semester'] ?? '';
$selected_board = $_POST['board'] ?? '';
$show_all_teachers = isset($_POST['show_all_teachers']);
$previous_subjects = $_POST['subject'] ?? [];
$previous_teachers = $_POST['teacher'] ?? [];
$success_msg = '';
$error_msg = '';
$clash_details = null;

// Handle saving timetable
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_timetable'])) {
    if ($selected_semester && $selected_board) {
        $class = $hod_department . ' ' . $selected_semester;
        $conflict = false;

        foreach ($days as $day) {
            foreach ($periods as $pnum => $ptime) {
                $teacher_id = $previous_teachers[$day][$pnum] ?? null;
                if (!empty($teacher_id)) {
                    $check = $conn->prepare("SELECT class, board FROM timetable WHERE teacher_id=? AND day=? AND time=? AND class!=?");
                    $check->bind_param("isss", $teacher_id, $day, $ptime, $class);
                    if (!$check->execute()) continue;
                    $check->store_result();
                    if ($check->num_rows > 0) {
                        $check->bind_result($existing_class, $existing_board);
                        $check->fetch();
                        $t_stmt = $conn->prepare("SELECT name FROM users WHERE id=?");
                        $t_stmt->bind_param("i", $teacher_id);
                        $t_stmt->execute();
                        $t_stmt->bind_result($teacher_name);
                        $t_stmt->fetch();
                        $t_stmt->close();

                        $clash_details = [
                            'teacher' => $teacher_name,
                            'day' => $day,
                            'time' => $ptime,
                            'class' => $existing_class,
                            'board' => $existing_board
                        ];
                        $conflict = true;
                        break 2;
                    }
                    $check->close();
                }
            }
        }

        if (!$conflict) {
            $del = $conn->prepare("DELETE FROM timetable WHERE class=? AND board=?");
            $del->bind_param("ss", $class, $selected_board);
            $del->execute();
            $del->close();

            $ins = $conn->prepare("INSERT INTO timetable (teacher_id, class, board, day, time, subject) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($days as $day) {
                foreach ($periods as $pnum => $ptime) {
                    $subject_id = $previous_subjects[$day][$pnum] ?? null;
                    $teacher_id = $previous_teachers[$day][$pnum] ?? null;

                    if (!empty($subject_id) || !empty($teacher_id)) {
                        if (empty($teacher_id)) $teacher_id = null;
                        $ins->bind_param("isssss", $teacher_id, $class, $selected_board, $day, $ptime, $subject_id);
                        $ins->execute();
                    }
                }
            }
            $ins->close();

            $log = $conn->prepare("INSERT INTO activity_log (user_id, action) VALUES (?, ?)");
            $action = "Updated timetable for $class ($selected_board)";
            $log->bind_param("is", $_SESSION['user_id'], $action);
            $log->execute();

            $success_msg = "✅ Timetable saved successfully!";
        }
    } else {
        $error_msg = "Missing semester or board.";
    }
}

// Load subjects for selected sem & board
$subject_list = [];
if ($selected_semester && $selected_board) {
    $stmt = $conn->prepare("SELECT id, name FROM subjects WHERE department=? AND semester=? AND board=?");
    $stmt->bind_param("sss", $hod_department, $selected_semester, $selected_board);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $subject_list[] = $row;
    }
    $stmt->close();
}

// Load teachers
$teacher_list = [];
if ($show_all_teachers) {
    $res = $conn->query("SELECT id, name, department FROM users WHERE role IN ('teacher', 'hod')");
} else {
    $res = $conn->prepare("SELECT id, name FROM users WHERE role IN ('teacher','hod') AND department=?");
    $res->bind_param("s", $hod_department);
    $res->execute();
    $res = $res->get_result();
}
while ($row = $res->fetch_assoc()) {
    $teacher_list[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Regular Timetable</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="../css/add_timetable.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<style>
    .error-box { color: red; font-weight: bold; border: 1px solid #f00; background: #fee; padding: 10px; }
    .success-box { color: green; font-weight: bold; border: 1px solid #0c0; background: #efe; padding: 10px; }
</style>
</head>
<body>

<div class="form-container">
  <h2>📅 Add Regular Timetable</h2>

  <?php if ($clash_details): ?>
    <div class="error-box">
      ⚠ Clash: Teacher ‘<?= htmlspecialchars($clash_details['teacher']) ?>’ already assigned on <?= $clash_details['day'] ?> at <?= $clash_details['time'] ?> in <?= $clash_details['class'] ?> (<?= $clash_details['board'] ?>)
    </div>
  <?php elseif ($error_msg): ?>
    <div class="error-box"><?= htmlspecialchars($error_msg) ?></div>
  <?php elseif ($success_msg): ?>
    <div class="success-box"><?= htmlspecialchars($success_msg) ?></div>
  <?php endif; ?>

  <form method="POST">
    <label>Semester:
      <select name="semester" required>
        <option value="">-- Select Semester --</option>
        <?php foreach (['1st sem','2nd sem','3rd sem','4th sem','5th sem','6th sem'] as $sem): ?>
          <option value="<?= $sem ?>" <?= $selected_semester == $sem ? 'selected' : '' ?>><?= $sem ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Board:
      <select name="board" required>
        <option value="">-- Select Board --</option>
        <option value="MGU" <?= $selected_board == 'MGU' ? 'selected' : '' ?>>MGU</option>
        <option value="AICTE" <?= $selected_board == 'AICTE' ? 'selected' : '' ?>>AICTE</option>
      </select>
    </label>

    <label><input type="checkbox" name="show_all_teachers" onchange="this.form.submit()" <?= $show_all_teachers ? 'checked' : '' ?>> Show All Teachers</label>
    <br>
    <button type="submit" name="show_editor">Show Timetable Editor</button>

    <?php if (!empty($subject_list)): ?>
      <hr><h3>📝 Timetable Editor</h3>
      <table class="editor-table">
        <tr>
          <th>Day / Period</th>
          <?php foreach ($periods as $time): ?><th><?= $time ?></th><?php endforeach; ?>
        </tr>
        <?php foreach ($days as $day): ?>
        <tr>
          <td><strong><?= $day ?></strong></td>
          <?php foreach (array_keys($periods) as $pnum): ?>
          <td>
            <?php
              $sub = $previous_subjects[$day][$pnum] ?? '';
              $tid = $previous_teachers[$day][$pnum] ?? '';
            ?>
            <select name="subject[<?= $day ?>][<?= $pnum ?>]" class="subject-select">
              <option value="">-- Subject --</option>
              <?php foreach ($subject_list as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $sub == $s['id'] ? 'selected' : '' ?>><?= $s['name'] ?></option>
              <?php endforeach; ?>
            </select>
            <br>
            <select name="teacher[<?= $day ?>][<?= $pnum ?>]" class="teacher-select">
              <option value="">-- Teacher --</option>
              <?php foreach ($teacher_list as $t): ?>
                <option value="<?= $t['id'] ?>" <?= $tid == $t['id'] ? 'selected' : '' ?>><?= $t['name'] ?></option>
              <?php endforeach; ?>
            </select>
          </td>
          <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
      </table>
      <br>
      <button type="submit" name="save_timetable">💾 Save Timetable</button>
    <?php endif; ?>
  </form>
</div>

<script>
$(document).ready(function() {
    $('.teacher-select').select2({ width: '100%' });
    $('.subject-select').select2({ width: '100%' });
});
</script>

</body>
</html>
