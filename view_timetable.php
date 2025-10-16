<?php
include 'connect.php';
session_start();

$sql = "SELECT * FROM timetables ORDER BY day, start_time";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Class</th><th>Subject</th><th>Day</th><th>Time</th><th>Type</th></tr>";

while ($row = $result->fetch_assoc()) {
  echo "<tr>
    <td>{$row['class']}</td>
    <td>{$row['subject']}</td>
    <td>{$row['day']}</td>
    <td>{$row['start_time']} - {$row['end_time']}</td>
    <td>{$row['type']}</td>
  </tr>";
}
echo "</table>";
?>