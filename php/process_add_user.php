<?php
session_start();
require 'db.php';
require_once 'logger.php'; // ✅ Load the logging function

// ✅ Allow only admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}

// ✅ Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); // For demo only – plaintext
    $role = $_POST['role'];
    $department = trim($_POST['department']);

    // ✅ Validate inputs
    if (empty($name) || empty($email) || empty($password) || empty($role) || empty($department)) {
        die("All fields are required.");
    }

    // ✅ Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "⚠️ A user with this email already exists.";
        $check->close();
        exit();
    }
    $check->close();

    // ✅ Insert into users table
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, department) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $password, $role, $department);

    if ($stmt->execute()) {
        // ✅ Log important roles only
        if (in_array(strtolower($role), ['teacher', 'hod', 'executive', 'principal', 'admin'])) {
            log_activity($_SESSION['user_id'], "Added new $role: $name (email: $email)");
        }

        header("Location: ../admin/manage_users.php?success=1");
        exit();
    } else {
        echo "❌ Failed to add user: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
