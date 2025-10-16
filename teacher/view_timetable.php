<?php
session_start();
require '../php/db.php';

// Check if logged in as teacher or hod (HOD may teach too)
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['teacher', 'hod'])) {
    header("Location: ../login/login_teacher.php");
    exit();
}
include '../partials/navbar.php';
$teacher_id = $_SESSION['user_id'];

// Define days & periods
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
$periods = [
    '1' => '9:00 – 10:00',
    '2' => '10:15 – 11:15',
    '3' => '11:20 – 12:20',
    '4' => '1:05 – 2:00',
    '5' => '2:05 – 3:00'
];

// Fetch timetable entries where this teacher teaches
$timetable = [];
$stmt = $conn->prepare("SELECT * FROM timetable WHERE teacher_id=?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $timetable[$row['day']][$row['time']] = [
        'subject_id' => $row['subject'],
        'class' => $row['class'],
        'board' => $row['board']
    ];
}
$stmt->close();

// Fetch subject names
$subjects = [];
$res = $conn->query("SELECT id, name FROM subjects");
while ($s = $res->fetch_assoc()) {
    $subjects[$s['id']] = $s['name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Teaching Timetable</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/view_timetable.css">
</head>
<body>

<div class="timetable-container">
  <h2>📅 My Teaching Timetable</h2>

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
              $class = $timetable[$day][$ptime]['class'];
              $board = $timetable[$day][$ptime]['board'];
              echo htmlspecialchars($subjects[$subject_id] ?? 'Unknown') . "<br>";
              echo "<small>" . htmlspecialchars($class) . " (" . htmlspecialchars($board) . ")</small>";
          } else {
              echo "-";
          }
          ?>
        </td>
      <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

</body>
</html>
