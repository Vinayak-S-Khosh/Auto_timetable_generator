<?php
session_start();
require '../php/db.php';
require_once '../php/logger.php'; // Adjust path if needed

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old = trim($_POST["old_course_name"]);
    $new = trim($_POST["new_course_name"]);

    $query = "UPDATE subjects SET department = ? WHERE department = ?";
    $stmt  = $conn->prepare($query);
    $stmt->bind_param("ss", $new, $old);

    if ($stmt->execute()) {
        // ✅ Log course rename
        log_activity($_SESSION['user_id'], "Renamed course from \"$old\" to \"$new\"");
        echo "success";
    } else {
        echo "fail";
    }

    $stmt->close();
}
?>
