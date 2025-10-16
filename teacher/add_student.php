<?php
session_start();
require '../php/db.php';

// Check teacher login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login/login_teacher.php");
    exit();
}
include '../partials/navbar.php';

$teacher_id = $_SESSION['user_id'];

// Get assigned class, department, board
$stmt = $conn->prepare("SELECT class, department, board FROM class_teachers WHERE teacher_id=?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("⚠️ You are not assigned as class teacher.");
}
$row = $res->fetch_assoc();
$class = $row['class'];
$department = $row['department'];
$board = $row['board'];
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Student</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
<link rel="stylesheet" href="../css/add_student.css">
</head>
<body>
<div class="form-container">
<h2>👨‍🎓 Add Student - <?= htmlspecialchars($class) ?> (<?= htmlspecialchars($board) ?>)</h2>

<form action="../php/add_student_process.php" method="POST">
  <input type="hidden" name="class" value="<?= htmlspecialchars($class) ?>">
  <input type="hidden" name="department" value="<?= htmlspecialchars($department) ?>">
  <input type="hidden" name="board" value="<?= htmlspecialchars($board) ?>">

  <input type="text" name="name" placeholder="Full Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="text" name="phone" placeholder="Phone" pattern="[0-9]{10}" required>
  <input type="date" name="dob" required>

  <button type="submit">➕ Register Student</button>
</form>
</div>
</body>
</html>
