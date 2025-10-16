<?php
session_start();
require '../php/db.php';

// Check if logged in as HOD
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    header("Location: ../login/login_hod.php");
    exit();
}

// Get department from session
$department = $_SESSION['department'] ?? '';

// Get POST data
$semester = $_POST['semester'] ?? '';
$board = $_POST['board'] ?? '';

if ($semester && $board && $department) {
    // Build class value, e.g., 'BCA 4th sem'
    $class = $department . ' ' . $semester;

    // Delete timetable entries matching class & board (case insensitive on class)
    $stmt = $conn->prepare("DELETE FROM timetable WHERE LOWER(class)=LOWER(?) AND board=?");
    $stmt->bind_param("ss", $class, $board);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to view page
header("Location: view_timetable.php");
exit();
?>
