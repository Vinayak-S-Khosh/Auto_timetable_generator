<?php
session_start();
require '../php/db.php';

// Check if teacher is logged in
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['teacher', 'hod'])) {
  header("Location: ../login/login_teacher.php");
    exit();
}
include '../partials/navbar.php';
$teacher_id = $_SESSION['user_id'];

// Fetch feedback where this teacher is the target
$stmt = $conn->prepare("SELECT content, created_at FROM feedback WHERE teacher_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Feedback</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/view_feedback.css">
</head>
<body>

<div class="feedback-container">
  <h2>📄 Feedback Received</h2>

  <?php if ($result->num_rows > 0): ?>
    <ul>
      <?php while ($row = $result->fetch_assoc()): ?>
        <li>
          <p><?php echo htmlspecialchars($row['content']); ?></p>
          <small>🕒 <?php echo htmlspecialchars($row['created_at']); ?></small>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php else: ?>
    <p>No feedback yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
