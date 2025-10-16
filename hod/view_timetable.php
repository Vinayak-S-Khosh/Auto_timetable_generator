<?php
session_start();
require '../php/db.php';

// Check if HOD is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    header("Location: ../login/login_hod.php");
    exit();
}
include '../partials/navbar.php';
$department = $_SESSION['department'] ?? '';

// Get selected semester & board from POST
$selected_semester = $_POST['semester'] ?? '';
$selected_board = $_POST['board'] ?? '';

// Build class like 'BCA 4th Sem'
$class = $department . ' ' . $selected_semester;

// DEBUG (remove later)
echo "<!-- DEBUG: department=[$department], selected_semester=[$selected_semester], class=[$class], board=[$selected_board] -->";

// Define days & periods
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
$periods = [
    '1' => '9:00 – 10:00',
    '2' => '10:15 – 11:15',
    '3' => '11:20 – 12:20',
    '4' => '1:05 – 2:00',
    '5' => '2:05 – 3:00'
];

// Fetch timetable entries if semester & board selected
$timetable = [];
if ($selected_semester && $selected_board) {
    $stmt = $conn->prepare("
        SELECT * FROM timetable WHERE LOWER(class)=LOWER(?) AND board=?
    ");
    $stmt->bind_param("ss", $class, $selected_board);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $timetable[$row['day']][$row['time']] = [
            'subject_id' => $row['subject'],
            'teacher_id' => $row['teacher_id']
        ];
    }
    $stmt->close();

    // DEBUG: show number of rows fetched
    echo "<!-- DEBUG: rows fetched: ".count($timetable)." -->";
}

// Fetch subjects
$subjects = [];
$res = $conn->query("SELECT id, name FROM subjects");
while ($s = $res->fetch_assoc()) {
    $subjects[$s['id']] = $s['name'];
}

// Fetch teachers
$teachers = [];
$res2 = $conn->query("SELECT id, name FROM users WHERE role='teacher'");
while ($t = $res2->fetch_assoc()) {
    $teachers[$t['id']] = $t['name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Timetable</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/view_timetable.css">
</head>
<body>

<div class="timetable-container">
  <h2>📅 View Timetable (<?= htmlspecialchars($department) ?>)</h2>

  <!-- Semester & Board form -->
  <form method="POST" style="margin-bottom: 20px;">
    <label>Semester:
      <select name="semester" required>
        <option value="">-- Select Semester --</option>
        <?php foreach (['4th Sem','5th Sem','6th Sem'] as $sem): ?>
          <option value="<?= htmlspecialchars($sem) ?>" <?= $selected_semester==$sem ? 'selected' : '' ?>><?= htmlspecialchars($sem) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Board:
      <select name="board" required>
        <option value="">-- Select Board --</option>
        <option value="MGU" <?= $selected_board=='MGU'?'selected':'' ?>>MGU</option>
        <option value="AICTE" <?= $selected_board=='AICTE'?'selected':'' ?>>AICTE</option>
      </select>
    </label>

    <button type="submit">Show Timetable</button>
  </form>

<?php if ($selected_semester && $selected_board): ?>
  <table class="timetable">
    <tr>
      <th>Day / Period</th>
      <?php foreach ($periods as $ptime): ?>
        <th><?= htmlspecialchars($ptime) ?></th>
      <?php endforeach; ?>
    </tr>
    <?php foreach ($days as $day): ?>
    <tr>
      <td><strong><?= htmlspecialchars($day) ?></strong></td>
      <?php foreach ($periods as $ptime): ?>
        <td>
          <?php
          if (isset($timetable[$day][$ptime])) {
              $subject_id = $timetable[$day][$ptime]['subject_id'];
              $teacher_id = $timetable[$day][$ptime]['teacher_id'];
              echo htmlspecialchars($subjects[$subject_id] ?? 'Unknown') . "<br>";
              echo "<small>" . htmlspecialchars($teachers[$teacher_id] ?? 'Unknown') . "</small>";
          } else {
              echo "-";
          }
          ?>
        </td>
      <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
  </table>

  <!-- Delete timetable -->
  <form method="POST" action="delete_regular_timetable.php"
        onsubmit="return confirm('Are you sure you want to delete this timetable?');">
    <input type="hidden" name="semester" value="<?= htmlspecialchars($selected_semester) ?>">
    <input type="hidden" name="board" value="<?= htmlspecialchars($selected_board) ?>">
    <button type="submit" style="background:#c00; color:#fff; padding:8px 16px; border:none; border-radius:4px;">
      🗑 Delete Timetable
    </button>
  </form>
<?php endif; ?>

</div>
</body>
</html>
