<?php
session_start();
require '../php/db.php';

// Check if teacher is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login/login_teacher.php");
    exit();
}
include '../partials/navbar.php';
$teacher_id = $_SESSION['user_id'];

// Find the class this teacher manages
$stmt = $conn->prepare("SELECT class FROM class_teachers WHERE teacher_id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("⚠️ You are not assigned as a class teacher.");
}

$row = $result->fetch_assoc();
$class = $row['class'];

// Fetch students of this class
$students_stmt = $conn->prepare("SELECT name, email, phone, dob FROM students WHERE class = ?");
$students_stmt->bind_param("s", $class);
$students_stmt->execute();
$students = $students_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Students - <?php echo htmlspecialchars($class); ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/view_students.css">
</head>
<body>

<div class="table-container">
  <h2>📋 Students in <?php echo htmlspecialchars($class); ?></h2>
  <?php if ($students->num_rows > 0): ?>
    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Date of Birth</th>
      </tr>
      <?php while ($student = $students->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($student['name']); ?></td>
        <td><?php echo htmlspecialchars($student['email']); ?></td>
        <td><?php echo htmlspecialchars($student['phone']); ?></td>
        <td><?php echo htmlspecialchars($student['dob']); ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>No students found in this class yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
