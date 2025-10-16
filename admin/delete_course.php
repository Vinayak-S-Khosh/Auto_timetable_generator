<?php
session_start();
require '../php/db.php';
require_once '../php/logger.php'; // Adjust path if needed

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['department'])) {
    // Make sure user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo "unauthorized";
        exit();
    }

    $department = trim($_POST['department']);

    $stmt = $conn->prepare("DELETE FROM subjects WHERE department = ?");
    $stmt->bind_param("s", $department);

    if ($stmt->execute()) {
        // ✅ Log course deletion
        log_activity($_SESSION['user_id'], "Deleted course '$department' and all its subjects");
        echo "success";
    } else {
        echo "fail";
    }

    $stmt->close();
}
?>
