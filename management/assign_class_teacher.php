<?php
session_start();
require '../php/db.php';

// Check HOD login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    header("Location: ../login/login_hod.php");
    exit();
}
include '../partials/navbar.php';
$department = $_SESSION['department'] ?? '';

// Fetch teachers of this department
$teachers = [];
$stmt = $conn->prepare("SELECT id, name FROM users WHERE role='teacher' AND department=?");
$stmt->bind_param("s", $department);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $teachers[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assign Class Teacher</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
<link rel="stylesheet" href="../css/assign_teacher.css">
</head>
<body>
<div class="form-container">
<h2>📌 Assign Class Teacher (<?= htmlspecialchars($department) ?>)</h2>

<form action="../php/assign_class_teacher_process.php" method="POST">
  <label>Semester:
    <select name="class" required>
      <option value="">-- Select Semester --</option>
      <?php foreach(['1st Sem','2nd Sem','3rd Sem','4th Sem','5th Sem','6th Sem'] as $sem): ?>
        <option value="<?= htmlspecialchars($sem) ?>"><?= htmlspecialchars($sem) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Board:
    <select name="board" required>
      <option value="">-- Select Board --</option>
      <option value="MGU">MGU</option>
      <option value="AICTE">AICTE</option>
    </select>
  </label>

  <label>Teacher:
    <select name="teacher_id" required>
      <option value="">-- Select Teacher --</option>
      <?php foreach ($teachers as $t): ?>
        <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <button type="submit">✅ Assign</button>
</form>
</div>
</body>
</html>
