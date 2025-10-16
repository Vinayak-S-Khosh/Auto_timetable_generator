<?php
require '../php/db.php';
require_once '../php/logger.php'; // Adjusted to correct path

session_start();

// Ensure only logged-in users can access
if (!isset($_SESSION['user_id'])) {
    echo "unauthorized";
    exit();
}

// Check for POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject_name = trim($_POST["subject_name"]);
    $department   = trim($_POST["department"]);
    $semester     = trim($_POST["semester"]);
    $board        = trim($_POST["board"]);

    // Validate input
    if ($subject_name === "" || $department === "" || $semester === "" || $board === "") {
        echo "empty";
        exit();
    }

    // Prepare and execute insert
    $query = "INSERT INTO subjects (name, semester, department, board) VALUES (?, ?, ?, ?)";
    $stmt  = $conn->prepare($query);
    $stmt->bind_param("ssss", $subject_name, $semester, $department, $board);

    if ($stmt->execute()) {
        // ✅ Log the activity
        log_activity($_SESSION['user_id'], "Added subject '{$subject_name}' under {$department}, {$semester} ({$board})");
        echo "success";
    } else {
        echo "error";
    }

    $stmt->close();
} else {
    echo "invalid";
}
?>
