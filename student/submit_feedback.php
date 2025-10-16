<?php
session_start();
require '../php/db.php';

// Check if student is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login/login_student.php");
    exit();
}
include '../partials/navbar.php';

// ✅ Fetch list of ALL teachers and HODs (no department filter)
$stmt = $conn->prepare("SELECT id, name FROM users WHERE role = 'teacher' OR role = 'hod'");
$stmt->execute();
$teachers = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submit Feedback</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="../css/submit_feedback.css">
</head>
<body>

<div class="form-container">
  <h2>📝 Submit Feedback</h2>

  <form action="../php/submit_feedback_process.php" method="POST">
    <label for="teacher">Select Teacher:</label>
    <select name="teacher_id" required>
      <option value="">-- Choose Teacher --</option>
      <?php while ($row = $teachers->fetch_assoc()): ?>
        <option value="<?php echo $row['id']; ?>">
          <?php echo htmlspecialchars($row['name']); ?>
        </option>
      <?php endwhile; ?>
    </select>

    <textarea name="content" placeholder="Write your feedback..." rows="5" required></textarea>

    <button type="submit">📨 Send Feedback</button>
  </form>
</div>

</body>
</html>
