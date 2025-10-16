<?php
session_start();
require 'db.php';

// Check login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    die("Unauthorized access.");
}

$teacher_id = $_SESSION['user_id'];
$id = intval($_POST['id'] ?? 0);

// Delete only if teacher owns it
$stmt = $conn->prepare("DELETE FROM announcements WHERE id=? AND teacher_id=?");
$stmt->bind_param("ii", $id, $teacher_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    // Check if headers have been sent
    if (headers_sent()) {
        // Fallback to JavaScript redirect
        echo "<script>window.location.href = '../teacher/view_teacher_announcement.php?deleted=1';</script>";
    } else {
        header("Location: ../teacher/view_teacher_announcement.php?deleted=1");
    }
    exit();
} else {
    echo "❌ Error deleting announcement or not allowed.";
}
exit();
?>