<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    die("Unauthorized");
}

$teacher_id = $_SESSION['user_id'];
$class = trim($_POST['class']);
$board = trim($_POST['board']);
$content = trim($_POST['content']);

if (empty($class) || empty($board) || empty($content)) {
    die("All fields are required.");
}

$stmt = $conn->prepare("INSERT INTO announcements (teacher_id, class, board, content, created_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("isss", $teacher_id, $class, $board, $content);

if ($stmt->execute()) {
    echo "<script>alert('✅ Announcement posted successfully!'); window.location='../announcement/post.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}
?>
