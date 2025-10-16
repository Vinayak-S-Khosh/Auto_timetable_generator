<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'principal') {
    header("Location: ../login/login_principal.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Principal Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/principal_dashboard.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="dashboard-container">
  <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 🏫</h1>

  <div class="actions">
    <!--<a href="../feedback/view_all_feedback.php">📄 View All Feedback</a>-->
    <a href="principal_feedback.php">📄 View Feedback</a>
    <a href="view_activity_log.php">🧾 View Activity Logs</a>
    <a href="../php/logout.php" class="logout">🚪 Logout</a>
  </div>
</div>

</body>
</html>
