<?php
session_start();
require '../php/db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['teacher', 'hod'])) {
  header("Location: ../login/login_teacher.php");
    exit();
}

include '../partials/navbar.php';
$teacher_id = $_SESSION['user_id'];

// Fetch unique classes taught by this teacher from timetable
$classOptions = [];
$sql = "SELECT DISTINCT class, board FROM timetable WHERE teacher_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $classOptions[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post Announcement</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/post_announcement.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="form-wrapper">
  <div class="form-container">
    <h2>📢 <span>Post Announcement</span></h2>

    <form action="../php/post_announcement_process.php" method="POST">
      <label for="class">Class:</label>
      <select name="class" required>
        <option value="">-- Select Class --</option>
        <?php foreach ($classOptions as $item): ?>
          <option value="<?= htmlspecialchars($item['class']) ?>"><?= htmlspecialchars($item['class']) ?></option>
        <?php endforeach; ?>
      </select>

      <label for="board">Board:</label>
      <select name="board" required>
        <option value="">-- Select Board --</option>
        <?php
          $uniqueBoards = array_unique(array_column($classOptions, 'board'));
          foreach ($uniqueBoards as $board) {
              echo '<option value="' . htmlspecialchars($board) . '">' . htmlspecialchars($board) . '</option>';
          }
        ?>
      </select>

      <label for="content">Announcement:</label>
      <textarea name="content" placeholder="Write your announcement here..." rows="5" required></textarea>

      <button type="submit"><i class="fas fa-paper-plane"></i> Post</button>
    </form>
  </div>
</div>

</body>
</html>
