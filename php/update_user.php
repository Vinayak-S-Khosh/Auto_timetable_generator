<?php
session_start();
require 'db.php';
require_once 'logger.php'; // ✅ Include the logger

// Allow only admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id    = $_POST['id'] ?? '';
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $role       = $_POST['role'] ?? '';
    $department = $_POST['department'] ?? '';

    // Basic validation
    if (empty($user_id) || empty($name) || empty($email) || empty($role)) {
        die("Missing required fields.");
    }

    // Update user info
    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, role = ?, department = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $email, $role, $department, $user_id);

    if ($stmt->execute()) {
        // ✅ Log the update
        log_activity($_SESSION['user_id'], "Updated user (ID: $user_id) to Name: $name, Role: $role, Dept: $department");

        header("Location: ../admin/manage_users.php?success=1");
        exit();
    } else {
        echo "Failed to update user.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
