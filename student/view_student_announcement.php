<?php
session_start();
require '../php/db.php';

// Check student login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login/login_student.php");
    exit();
}

include '../partials/navbar.php';

// Get class and board from session
$class = $_SESSION['class'] ?? '';
$board = $_SESSION['board'] ?? '';

// Validate
if (empty($class) || empty($board)) {
    echo "<p>Error: Missing class or board information.</p>";
    exit();
}

// Fetch announcements filtered by class and board (no department)
$stmt = $conn->prepare("
    SELECT content, created_at, teacher_id 
    FROM announcements 
    WHERE class = ? AND board = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("ss", $class, $board);
$stmt->execute();
$result = $stmt->get_result();

// Fetch teacher names (for displaying teacher info)
$teachers = [];
$res = $conn->query("SELECT id, name FROM users WHERE role='teacher' OR role='hod'");
while ($t = $res->fetch_assoc()) {
    $teachers[$t['id']] = $t['name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Announcements</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/student_announcement.css">
</head>
<body>

<div class="announcements-container">
  <h2>📢 Announcements for <?= htmlspecialchars($class); ?> (<?= htmlspecialchars($board); ?>)</h2>

  <?php if ($result->num_rows > 0): ?>
    <ul class="announcement-list">
      <?php while ($row = $result->fetch_assoc()): ?>
        <li class="announcement-item">
          <p><?= htmlspecialchars($row['content']); ?></p>
          <div class="meta">
            <small>🕒 <?= htmlspecialchars($row['created_at']); ?></small>
            <small>👤 <?= htmlspecialchars($teachers[$row['teacher_id']] ?? 'Unknown'); ?></small>
          </div>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php else: ?>
    <p>No announcements yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
