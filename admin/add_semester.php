<?php
require '../php/db.php';

$department = $_POST['department'] ?? '';
$semester = $_POST['semester'] ?? '';
$board = $_POST['board'] ?? '';

if ($department && $semester && $board) {
    // Check if the semester already exists
    $check_query = "SELECT * FROM subjects WHERE department = ? AND semester = ? AND board = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("sss", $department, $semester, $board);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "exists";
        exit;
    }

    // Insert a dummy subject row to represent the semester
    $name = '-';
    $insert_query = "INSERT INTO subjects (department, semester, board, name) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("ssss", $department, $semester, $board, $name);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "error";
}
