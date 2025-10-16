<?php
session_start();
require 'db.php';
require_once 'logger.php';

// Allow only admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}

// Validate user ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request.");
}

$userId = $_GET['id'];

// Fetch user info before deletion (for logging)
$stmt = $conn->prepare("SELECT name, role FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}

// Delete the user
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
if ($stmt->execute()) {
    // ✅ Log the deletion
    log_activity($_SESSION['user_id'], "Deleted {$user['role']}: {$user['name']} (ID: $userId)");
    header("Location: ../admin/manage_users.php?deleted=1");
    exit();
} else {
    echo "Failed to delete user.";
}
$stmt->close();
$conn->close();
?>
