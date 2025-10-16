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

$selected_semester = $_POST['semester'] ?? '';
$selected_board = $_POST['board'] ?? '';

// Fetch internal exam timetable
$exams = [];
if ($selected_semester && $selected_board) {
    $stmt = $conn->prepare("
        SELECT * FROM internal_exam_timetable 
        WHERE department=? AND semester=? AND board=?
        ORDER BY date, start_time
    ");
    $stmt->bind_param("sss", $department, $selected_semester, $selected_board);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $exams[] = $row;
    }
    $stmt->close();
}

// Fetch subjects
$subjects = [];
$res = $conn->query("SELECT id, name FROM subjects");
while ($s = $res->fetch_assoc()) {
    $subjects[$s['id']] = $s['name'];
}

/*
// ✅ DEBUG: uncomment to see fetched exams
echo "<pre>"; print_r($exams); echo "</pre>";
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Internal Exam Timetable</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
<link rel="stylesheet" href="../css/view_timetable.css">
</head>
<body>

<div class="timetable-container">
  <h2>📄 View Internal Exam Timetable (<?= htmlspecialchars($department) ?>)</h2>

  <form method="POST" style="margin-bottom:20px;">
    <label>Semester:
      <select name="semester" required>
        <option value="">-- Select Semester --</option>
        <?php foreach (['BCA 4th Sem','BCA 5th Sem','BCA 6th Sem'] as $sem): ?>
          <option value="<?= htmlspecialchars($sem) ?>" <?= $selected_semester==$sem?'selected':'' ?>><?= htmlspecialchars($sem) ?></option>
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
  <?php if ($exams): ?>
  <table class="timetable">
    <tr>
      <th>Date</th>
      <th>Start</th>
      <th>End</th>
      <th>Subject</th>
      <th>Room</th>
    </tr>
    <?php foreach ($exams as $exam): ?>
    <tr>
      <td><?= htmlspecialchars($exam['date']) ?></td>
      <td><?= htmlspecialchars($exam['start_time']) ?></td>
      <td><?= htmlspecialchars($exam['end_time']) ?></td>
      <td><?= htmlspecialchars($subjects[$exam['subject_id']] ?? 'Unknown') ?></td>
      <td><?= htmlspecialchars($exam['room']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <?php else: ?>
    <p>No timetable found for selected semester and board.</p>
  <?php endif; ?>
<?php endif; ?>

</div>
</body>
</html>
