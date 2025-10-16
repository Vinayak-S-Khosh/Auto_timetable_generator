<?php
session_start();
require '../php/db.php';
require_once '../php/logger.php'; // Make sure path is correct

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Fetch subject name before deletion
    $stmt = $conn->prepare("SELECT name FROM subjects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $subject = $result->fetch_assoc();
    $stmt->close();

    if (!$subject) {
        echo "not_found";
        exit();
    }

    // Proceed to delete
    $stmt = $conn->prepare("DELETE FROM subjects WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // ✅ Log the deletion with subject name
        log_activity($_SESSION['user_id'], "Deleted subject '{$subject['name']}' (ID: $id)");
        echo "success";
    } else {
        echo "fail";
    }

    $stmt->close();
}
?>
