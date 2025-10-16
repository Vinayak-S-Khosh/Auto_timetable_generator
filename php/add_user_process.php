<?php
session_start();
require '../php/db.php';

// Only allow admin to access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];
    $department = $_POST['department'] ?? null;

    // Basic validation
    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        header("Location: ../admin/add_user.php?error=empty");
        exit();
    }

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: ../admin/add_user.php?error=exists");
        exit();
    }

    $check->close();

    // Insert new user (without password hashing as per your instructions)
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, department) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $password, $role, $department);
    
    if ($stmt->execute()) {
        header("Location: ../admin/manage_users.php?success=1");
    } else {
        header("Location: ../admin/add_user.php?error=insert");
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
