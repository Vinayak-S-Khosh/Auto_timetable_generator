<?php
session_start();
require '../php/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}


$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../css/admin_dashboard.css">
</head>
<body>

<div class="dashboard-container">
  <div class="dashboard-box">
    <h2> 👨🏻‍💻Welcome, <?php echo htmlspecialchars($name); ?></h2>
    <p>Role: <strong>Admin</strong></p>

    <a href="manage_users.php" class="dashboard-btn">👥 Manage Users</a>
    <a href="add_user.php" class="dashboard-btn">➕ Add Users</a>
    <a href="manage_courses.php" class="dashboard-btn">📚 Manage Courses & Subjects</a>
    <a href="view_activity_log.php" class="dashboard-btn">📜 View Activity Log</a>

    <a href="../php/logout.php" class="logout-btn">🔒 Logout</a>
  </div>
</div>

</body>
</html>
