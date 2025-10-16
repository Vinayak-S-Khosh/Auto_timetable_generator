<?php
session_start();
require '../php/db.php';

// Check if logged in as student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login/login_student.php");
    exit();
}
include '../partials/navbar.php';
$class = $_SESSION['class'] ?? '';       // e.g., 'BCA 4th Sem'
$board = $_SESSION['board'] ?? '';       // e.g., 'MGU'

// DEBUG: Show what is actually in session
/*echo "<pre style='color:red;'>DEBUG SESSION:
class = [$class]
board = [$board]
</pre>";*/

// Define days & periods
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
$periods = [
    '1' => '9:00 – 10:00',
    '2' => '10:15 – 11:15',
    '3' => '11:20 – 12:20',
    '4' => '1:05 – 2:00',
    '5' => '2:05 – 3:00'
];

// Fetch timetable entries (case insensitive)
$timetable = [];
$row_count = 0;
if ($class && $board) {
    $stmt = $conn->prepare("
        SELECT * FROM timetable WHERE LOWER(class)=LOWER(?) AND board=?
    ");
    $stmt->bind_param("ss", $class, $board);
    $stmt->execute();
    $result = $stmt->get_result();
    $row_count = $result->num_rows; // get number of rows
    while ($row = $result->fetch_assoc()) {
        $timetable[$row['day']][$row['time']] = [
            'subject_id' => $row['subject'],
            'teacher_id' => $row['teacher_id']
        ];
    }
    $stmt->close();
}

// DEBUG: Show number of rows found
/*echo "<pre style='color:red;'>DEBUG:
Rows found in timetable = [$row_count]
</pre>";*/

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
  <title>My Timetable</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/view_timetable.css">
</head>
<body>

<div class="timetable-container">
  <h2>📅 My Class Timetable (<?= htmlspecialchars($class) ?> - <?= htmlspecialchars($board) ?>)</h2>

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
</div>

</body>
</html>
