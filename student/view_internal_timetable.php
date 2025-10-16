<?php
session_start();
require '../php/db.php';

// Check if logged in as student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login/login_student.php");
    exit();
}
include '../partials/navbar.php';
$department = $_SESSION['department'];
$semester = $_SESSION['class'];  // should be BCA 4th Sem
$board = $_SESSION['board'] ?? '';

echo "<pre>DEBUG SESSION:\ndepartment: [$department]\nsemester: [$semester]\nboard: [$board]</pre>";

$exams = [];
if ($department && $semester && $board) {
    $stmt = $conn->prepare("
        SELECT * FROM internal_exam_timetable
        WHERE department=? AND semester=? AND board=?
        ORDER BY date, start_time
    ");
    $stmt->bind_param("sss", $department, $semester, $board);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $exams[] = $row;
    }
    $stmt->close();
}

echo "<pre>DEBUG ROWS: " . count($exams) . "</pre>";

$subjects = [];
$res = $conn->query("SELECT id, name FROM subjects");
while ($row = $res->fetch_assoc()) {
    $subjects[$row['id']] = $row['name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Internal Exam Timetable</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
<link rel="stylesheet" href="../css/view_timetable.css">
</head>
<body>
<div class="timetable-container">
<h2>📄 My Internal Exam Timetable</h2>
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
<p>No internal exam timetable found yet.</p>
<?php endif; ?>
</div>
</body>
</html>
