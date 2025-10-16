<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    die("Access denied");
}

$department = $_POST['department'] ?? '';
$semester = $_POST['semester'] ?? '';
$board = $_POST['board'] ?? '';
$assignments = $_POST['assignments'] ?? [];

if (!$department || !$semester || !$board) {
    header("Location: ../hod/assign_teachers.php?error=missing_data");
    exit();
}

try {
    // Start transaction
    $conn->begin_transaction();
    
    // Delete existing assignments for this department/semester/board
    $stmt = $conn->prepare("DELETE FROM teacher_subject_assignments WHERE department = ? AND semester = ? AND board = ?");
    $stmt->bind_param("sss", $department, $semester, $board);
    $stmt->execute();
    $stmt->close();
    
    // Insert new assignments
    $stmt = $conn->prepare("INSERT INTO teacher_subject_assignments (teacher_id, subject_id, department, semester, board) VALUES (?, ?, ?, ?, ?)");
    
    $success_count = 0;
    foreach ($assignments as $subject_id => $teacher_id) {
        if (!empty($teacher_id)) {
            $stmt->bind_param("iisss", $teacher_id, $subject_id, $department, $semester, $board);
            if ($stmt->execute()) {
                $success_count++;
            }
        }
    }
    $stmt->close();
    
    // Commit transaction
    $conn->commit();
    
    // Log activity
    $log = $conn->prepare("INSERT INTO activity_log (user_id, action) VALUES (?, ?)");
    $action = "Assigned teachers to subjects for $department $semester ($board) - $success_count assignments";
    $log->bind_param("is", $_SESSION['user_id'], $action);
    $log->execute();
    $log->close();
    
    header("Location: ../hod/assign_teachers.php?success=1&semester=" . urlencode($semester) . "&board=" . urlencode($board));
    exit();
    
} catch (Exception $e) {
    // Rollback transaction
    $conn->rollback();
    header("Location: ../hod/assign_teachers.php?error=database_error");
    exit();
}
?>
