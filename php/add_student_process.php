<?php
session_start();
require 'db.php';

// Check teacher login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    die("Access denied");
}

// Get data from form
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$dob = $_POST['dob'] ?? '';
$class = $_POST['class'] ?? '';             // e.g., "6th sem"
$department = $_POST['department'] ?? '';   // e.g., "BCA"
$board = $_POST['board'] ?? '';

$added_by = $_SESSION['user_id'];

// Build full class name like "BCA 6th sem"
$full_class = $department . ' ' . $class;

// Create default password: part before @ + 123
$email_prefix = strstr($email, '@', true);
$default_password = $email_prefix . '123';   // e.g., aishu123

// DEBUG: check values
echo "<!-- DEBUG: name=$name, email=$email, phone=$phone, dob=$dob, class=$class, department=$department, board=$board, full_class=$full_class, default_password=$default_password -->";

// Validate required fields
if (!$name || !$email || !$phone || !$dob || !$class || !$department || !$board) {
    die("⚠️ All fields are required (debug).");
}

// Insert into students table (keep class as "6th sem")
$stmt1 = $conn->prepare("INSERT INTO students (name, email, phone, dob, class, department, board, added_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt1->bind_param("sssssssi", $name, $email, $phone, $dob, $class, $department, $board, $added_by);
$ok1 = $stmt1->execute();
$stmt1->close();

// DEBUG
if ($ok1) {
    echo "<!-- DEBUG: Inserted into students table -->";
} else {
    echo "<!-- DEBUG: Failed to insert into students table -->";
}

// Insert into users table (save class as "BCA 6th sem")
$role = 'student';
$stmt2 = $conn->prepare("INSERT INTO users (name, email, password, role, class, department, board) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt2->bind_param("sssssss", $name, $email, $default_password, $role, $full_class, $department, $board);
$ok2 = $stmt2->execute();
$stmt2->close();

// DEBUG
if ($ok2) {
    echo "<!-- DEBUG: Inserted into users table -->";
} else {
    echo "<!-- DEBUG: Failed to insert into users table -->";
}

$conn->close();

// ✅ Success message and redirect
if ($ok1 && $ok2) {
    echo "<script>alert('✅ Student added successfully!'); window.location='../teacher/add_student.php';</script>";
    exit();
} else {
    echo "⚠️ Something went wrong while adding student (debug).";
}
?>
