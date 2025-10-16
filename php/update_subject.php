<?php
session_start();
require '../php/db.php';

// Allow only admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['subject_name'] ?? '');
    $semester = $_POST['semester'] ?? '';
    $department = $_POST['department'] ?? '';
    $board = $_POST['board'] ?? '';

    // Validate inputs
    if (!$id || empty($name) || empty($semester) || empty($department) || empty($board)) {
        echo "<script>alert('All fields are required.'); history.back();</script>";
        exit();
    }

    // Update subject
    $stmt = $conn->prepare("UPDATE subjects SET subject_name = ?, semester = ?, department = ?, board = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $semester, $department, $board, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Subject updated successfully.'); window.location.href = '../admin/view_subjects.php';</script>";
    } else {
        echo "<script>alert('Failed to update subject.'); history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href = '../admin/view_subjects.php';</script>";
}
?>
