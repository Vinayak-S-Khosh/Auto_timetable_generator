<?php
session_start();
require '../php/db.php';
require_once '../php/logger.php'; // Make sure this path is correct

// Only allow logged-in users
if (!isset($_SESSION['user_id'])) {
    echo "unauthorized";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id   = $_POST["subject_id"];
    $name = trim($_POST["subject_name"]);

    $query = "UPDATE subjects SET name = ? WHERE id = ?";
    $stmt  = $conn->prepare($query);
    $stmt->bind_param("si", $name, $id);

    if ($stmt->execute()) {
        // ✅ Log the subject rename
        log_activity($_SESSION['user_id'], "Renamed subject ID $id to \"$name\"");
        echo "success";
    } else {
        echo "fail";
    }

    $stmt->close();
}
?>
