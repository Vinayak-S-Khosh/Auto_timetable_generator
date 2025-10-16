<?php
session_start();
require 'db.php';

// Check HOD login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    die("Unauthorized");
}

$department = $_SESSION['department'] ?? '';
$class = $_POST['class'] ?? '';
$board = $_POST['board'] ?? '';
$teacher_id = $_POST['teacher_id'] ?? '';

if ($department && $class && $board && $teacher_id) {
    // Remove existing assignment if any
    $del = $conn->prepare("DELETE FROM class_teachers WHERE department=? AND class=? AND board=?");
    $del->bind_param("sss", $department, $class, $board);
    $del->execute();
    $del->close();

    // Insert new
    $ins = $conn->prepare("INSERT INTO class_teachers (teacher_id, department, class, board) VALUES (?, ?, ?, ?)");
    $ins->bind_param("isss", $teacher_id, $department, $class, $board);
    if ($ins->execute()) {
        echo "<script>alert('✅ Class teacher assigned successfully!'); window.location='../management/assign_class_teacher.php';</script>";
    } else {
        echo "Error: " . $ins->error;
    }
    $ins->close();
} else {
    die("Missing fields");
}
?>
