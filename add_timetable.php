<?php
include 'connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $subject = $_POST['subject'];
  $day = $_POST['day'];
  $start_time = $_POST['start_time'];
  $end_time = $_POST['end_time'];
  $class = $_POST['class'];
  $type = $_POST['type'];
  $teacher_id = $_SESSION['user_id'];

  $stmt = $conn->prepare("INSERT INTO timetables (teacher_id, subject, day, start_time, end_time, class, type) VALUES (?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("issssss", $teacher_id, $subject, $day, $start_time, $end_time, $class, $type);
  $stmt->execute();

  echo "Timetable added.";
}
?>