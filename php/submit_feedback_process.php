<?php
session_start();
require 'db.php';

// Check if student is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    die("Unauthorized access.");
}

// Get data
$student_id = $_SESSION['user_id'];
$teacher_id = $_POST['teacher_id'];
$content = trim($_POST['content']);

// Validate
if (empty($teacher_id) || empty($content)) {
    die("All fields are required.");
}

// Insert into feedback table
$stmt = $conn->prepare("INSERT INTO feedback (teacher_id, content) VALUES (?, ?)");
$stmt->bind_param("is", $teacher_id, $content);

if ($stmt->execute()) {
    echo "<script>alert('✅ Feedback submitted successfully!'); window.location='../student/dashboard.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}
?>
