<?php
session_start();
require '../php/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login/login_student.php");
    exit();
}

// Fetch user session data
$class = $_SESSION['class'];
$board = $_SESSION['board'];

// Check for new announcements
$stmt = $conn->prepare("
    SELECT MAX(created_at) as latest_time 
    FROM announcements 
    WHERE class=? AND board=?
");
$stmt->bind_param("ss", $class, $board);
$stmt->execute();
$stmt->bind_result($latest_time);
$stmt->fetch();
$stmt->close();

if ($latest_time) {
    if (!isset($_SESSION['last_seen_announcement_time']) || $_SESSION['last_seen_announcement_time'] < $latest_time) {
        $_SESSION['new_announcement'] = true;
        $_SESSION['last_seen_announcement_time'] = $latest_time;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="../css/student_dashboard.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="dashboard-container">
  <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h1>
  <p>Your class: <strong><?php echo htmlspecialchars($class); ?></strong></p>
  <p>Board: <strong><?php echo htmlspecialchars($board); ?></strong></p>

  <?php if (isset($_SESSION['new_announcement']) && $_SESSION['new_announcement']): ?>
    <div class="toast" id="announcementToast">
      📢 New announcement available! 
      <a href="view_student_announcement.php">View now</a>
      <span class="close-toast" onclick="dismissToast()">✖</span>
    </div>
    <?php unset($_SESSION['new_announcement']); ?>
  <?php endif; ?>

  <div class="actions">
    <a href="view_timetable.php">📅 View Timetable</a>
    <a href="view_internal_timetable.php">📄 View Internal Exam Timetable</a>
    <a href="submit_feedback.php">📝 Submit Feedback</a> 
    <a href="view_student_announcement.php">📢 View Announcements</a>
    <a href="../php/logout.php" class="logout">🚪 Logout</a>
  </div>
</div>

<script>
function dismissToast() {
  const toast = document.getElementById("announcementToast");
  if (toast) toast.style.display = "none";
}
</script>

</body>
</html>
