<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    header("Location: ../login/login_hod.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>HOD Dashboard</title>
  <link rel="stylesheet" href="../css/hod_dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="dashboard-container">
  <div class="dashboard-header">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 🧑‍💼</h1>
    <p>Department: <strong><?php echo htmlspecialchars($_SESSION['department']); ?></strong></p>
  </div>

  <div class="card-grid">
    <a href="view_timetable.php" class="dashboard-card">
      <i class="fas fa-table"></i>
      <span>View Timetable</span>
    </a>

    <a href="add_regular_timetable.php" class="dashboard-card">
      <i class="fas fa-plus-square"></i>
      <span>Add Timetable</span>
    </a>

    <a href="add_internal_timetable.php" class="dashboard-card">
      <i class="fas fa-pencil-alt"></i>
      <span>Add Internal Exam</span>
    </a>

    <a href="view_internal_timetable.php" class="dashboard-card">
      <i class="fas fa-calendar-alt"></i>
      <span>View Internal Exam</span>
    </a>

    <a href="../management/assign_class_teacher.php" class="dashboard-card">
      <i class="fas fa-user-check"></i>
      <span>Assign Class Teachers</span>
    </a>

    <a href="view_feedback.php" class="dashboard-card">
      <i class="fas fa-comments"></i>
      <span>View Feedback</span>
    </a>

    <a href="../announcement/post.php" class="dashboard-card">
      <i class="fas fa-bullhorn"></i>
      <span>Post Announcement</span>
    </a>

    <a href="../teacher/view_feedback.php" class="dashboard-card">
      <i class="fas fa-envelope-open-text"></i>
      <span>View My Feedback</span>
    </a>

    <a href="../php/logout.php" class="logout-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
  </div>
</div>

</body>
</html>
