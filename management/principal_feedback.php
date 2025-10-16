<?php
session_start();
require '../php/db.php';

// Check if principal is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'principal') {
    header("Location: ../login/login_principal.php");
    exit();
}
include '../partials/navbar.php';
// Fetch all feedback joined with teacher names & departments
$stmt = $conn->prepare("
    SELECT f.content, f.created_at, u.name AS teacher_name, u.department
    FROM feedback f
    JOIN users u ON f.teacher_id = u.id
    ORDER BY f.created_at DESC
");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Feedback - Principal View</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/principal_feedback.css">
</head>
<body>

<div class="feedback-container">
  <h2>📄 All Teachers' Feedback Overview</h2>

  <?php if ($result->num_rows > 0): ?>
    <ul>
      <?php while ($row = $result->fetch_assoc()): ?>
        <li>
          <strong>👩‍🏫 <?php echo htmlspecialchars($row['teacher_name']); ?></strong>
          <em>(<?php echo htmlspecialchars($row['department']); ?> Department)</em><br>
          <p><?php echo htmlspecialchars($row['content']); ?></p>
          <small>🕒 <?php echo htmlspecialchars($row['created_at']); ?></small>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php else: ?>
    <p>No feedback found yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
