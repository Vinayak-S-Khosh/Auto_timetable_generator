<?php
require_once 'db.php';

function log_activity($user_id, $action) {
    global $conn;

    $stmt = $conn->prepare("INSERT INTO activity_log (user_id, action) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $action);
    $stmt->execute();
}
