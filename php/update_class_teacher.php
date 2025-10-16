<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    die("Unauthorized access.");
}

// Create table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS class_teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class VARCHAR(50),
  teacher_id INT,
  department VARCHAR(100)
)");

$assignments = $_POST['assignments'] ?? [];
$department = $_SESSION['department'];

// Remove previous assignments for this dept
$conn->query("DELETE FROM class_teachers WHERE department = '$department'");

// Insert new
foreach ($assignments as $class => $teacher_id) {
    if (!empty($teacher_id)) {
        $stmt = $conn->prepare("INSERT INTO class_teachers (class, teacher_id, department) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $class, $teacher_id, $department);
        $stmt->execute();
    }
}

echo "<script>alert('Class teachers updated successfully.'); window.location='../hod/dashboard.php';</script>";
