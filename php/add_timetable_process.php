<?php
session_start();
require 'db.php';

// Check if HOD is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    die("Unauthorized access.");
}

// Get form data
$class = trim($_POST['class']);
$day = trim($_POST['day']);
$time = trim($_POST['time']);
$subject = trim($_POST['subject']);
$teacher_id = $_POST['teacher_id'];

// Validate
if (empty($class) || empty($day) || empty($time) || empty($subject) || empty($teacher_id)) {
    die("All fields are required.");
}

// Insert into timetable table
$stmt = $conn->prepare("
    INSERT INTO timetable (teacher_id, class, day, time, subject)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("issss", $teacher_id, $class, $day, $time, $subject);

if ($stmt->execute()) {
    echo "<script>alert('✅ Timetable entry added!'); window.location='../hod/dashboard.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}
?>
