<?php
session_start();
require '../php/db.php';

// Check if HOD is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    header("Location: ../login/login_hod.php");
    exit();
}
include '../partials/navbar.php';
// Get HOD's department from session
$department = $_SESSION['department'];

// Fetch feedback joined with teacher names, only for teachers in same department
$stmt = $conn->prepare("
    SELECT f.content, f.created_at, u.name AS teacher_name
    FROM feedback f
    JOIN users u ON f.teacher_id = u.id
    WHERE u.department = ?
    ORDER BY f.created_at DESC
");
$stmt->bind_param("s", $department);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Feedback - HOD View</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/hod_feedback.css">
</head>
<body>

<div class="feedback-container">
  <h2>📄 Feedback for Teachers in <?php echo htmlspecialchars($department); ?> Department</h2>

  <?php if ($result->num_rows > 0): ?>
    <ul>
      <?php while ($row = $result->fetch_assoc()): ?>
        <li>
          <strong>👩‍🏫 <?php echo htmlspecialchars($row['teacher_name']); ?></strong><br>
          <p><?php echo htmlspecialchars($row['content']); ?></p>
          <small>🕒 <?php echo htmlspecialchars($row['created_at']); ?></small>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php else: ?>
    <p>No feedback found for your department yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
