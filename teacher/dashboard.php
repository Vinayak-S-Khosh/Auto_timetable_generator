<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require '../php/db.php';

// Check login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login/login_teacher.php");
    exit();
}

$name = $_SESSION['name'];
$department = $_SESSION['department'];
$teacher_id = $_SESSION['user_id'];

// Get class teacher status
$stmt = $conn->prepare("SELECT class FROM class_teachers WHERE teacher_id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$is_class_teacher = ($result->num_rows > 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Dashboard</title>
  <link rel="stylesheet" href="../css/teacher_dashboard.css">
</head>
<body>

<!-- Debug Info -->
<!--<div class="debug-info">
  <p>DEBUG: Session Teacher ID = <?= $teacher_id ?></p>
  <p>DEBUG: Is Class Teacher? <?= $is_class_teacher ? "YES" : "NO" ?></p>
</div>-->

<div class="dashboard-container">
  <h1>Welcome, <?= htmlspecialchars($name) ?> 👩‍🏫</h1>
  <p>Department: <strong><?= htmlspecialchars($department) ?></strong></p>

  <div class="actions">
    <a href="view_timetable.php">📅 View Timetable</a>
    <a href="../announcement/post.php">📢 Post Announcement</a>
    <a href="view_teacher_announcement.php">📢 Manage My Announcements</a>
    <a href="../teacher/view_feedback.php">📄 View Feedback</a>
    <?php if ($is_class_teacher): ?>
      <a href="add_student.php">➕ Add Student</a>
    <?php endif; ?>
    <a href="view_students.php">📋 View Students</a>
    <a href="../php/logout.php" class="logout">🚪 Logout</a>
  </div>
</div>

</body>
</html>
