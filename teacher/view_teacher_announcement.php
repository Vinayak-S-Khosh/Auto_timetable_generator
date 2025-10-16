<?php
session_start();
require '../php/db.php';

// Check login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login/login_teacher.php");
    exit();
}

include '../partials/navbar.php';

$teacher_id = $_SESSION['user_id'];

// Fetch announcements posted by this teacher
$stmt = $conn->prepare("
    SELECT id, class, board, content, created_at
    FROM announcements
    WHERE teacher_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Announcements</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/view_announcement.css">
</head>
<body>

<div class="announcement-wrapper">
  <h2>📢 My Announcements</h2>

  <?php if ($result->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>Content</th>
          <th>Class</th>
          <th>Board</th>
          <th>Created At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['content']) ?></td>
            <td><?= htmlspecialchars($row['class']) ?></td>
            <td><?= htmlspecialchars($row['board']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td>
              <form action="../php/delete_announcement.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button type="submit" class="delete-btn">🗑 Delete</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No announcements posted yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
