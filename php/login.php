<?php
session_start();
require 'db.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'] ?? '';

    // Validate inputs
    if (empty($email) || empty($password) || empty($role)) {
        die("Missing credentials.");
    }

    // Fetch user by email & role
    $stmt = $conn->prepare("SELECT id, name, email, password, role, class, department, board 
                            FROM users WHERE email = ? AND role = ?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Check plaintext password
        if ($password === $user['password']) {

            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['class'] = $user['class'] ?? '';
            $_SESSION['department'] = $user['department'] ?? '';
            $_SESSION['board'] = $user['board'] ?? '';

            // Add to activity log
            $log = $conn->prepare("INSERT INTO activity_log (user_id, action) VALUES (?, 'Login')");
            $log->bind_param("i", $user['id']);
            $log->execute();

            // Redirect based on role
            switch ($user['role']) {
                case 'student':
                    header("Location: ../student/dashboard.php");
                    break;
                case 'teacher':
                    header("Location: ../teacher/dashboard.php");
                    break;
                case 'hod':
                    header("Location: ../hod/dashboard.php");
                    break;
                case 'principal':
                    header("Location: ../management/principal.php");
                    break;
                case 'executive':
                    header("Location: ../management/executive.php");
                    break;
                case 'admin':
                    header("Location: ../admin/admin_dashboard.php");
                    break;
                default:
                    echo "Invalid role.";
            }
            exit();
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "User not found or role mismatch.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
