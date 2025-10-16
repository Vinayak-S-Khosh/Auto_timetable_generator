<?php
session_start();  // ✅ Start session first

require '../php/db.php';

// Check if HOD logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    header("Location: ../login/login_hod.php");
    exit();
}

// ✅ Add navbar *after* starting session to avoid session_start warning
include '../partials/navbar.php';

$department = $_SESSION['department'] ?? '';

$selected_semester = $_POST['semester'] ?? '';
$selected_board = $_POST['board'] ?? '';

// Fetch subjects if semester & board selected
$subject_list = [];
if ($selected_semester && $selected_board && $department) {
    $stmt = $conn->prepare("SELECT id, name FROM subjects WHERE department=? AND semester=? AND board=?");
    $stmt->bind_param("sss", $department, $selected_semester, $selected_board);
    $stmt->execute();
    $subjects = $stmt->get_result();
    while ($row = $subjects->fetch_assoc()) {
        $subject_list[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Internal Exam Timetable</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
<link rel="stylesheet" href="../css/add_timetable.css">
</head>
<body>
<div class="form-container">
  <h2>📝 Add Internal Exam Timetable (<?= htmlspecialchars($department) ?>)</h2>

  <form method="POST">
    <label>Semester:
      <select name="semester" required>
        <option value="">-- Select Semester --</option>
        <option value="4th Sem" <?= $selected_semester=='4th Sem'?'selected':'' ?>>4th Sem</option>
        <option value="5th Sem" <?= $selected_semester=='5th Sem'?'selected':'' ?>>5th Sem</option>
        <option value="6th Sem" <?= $selected_semester=='6th Sem'?'selected':'' ?>>6th Sem</option>
      </select>
    </label>
    <label>Board:
      <select name="board" required>
        <option value="">-- Select Board --</option>
        <option value="MGU" <?= $selected_board=='MGU'?'selected':'' ?>>MGU</option>
        <option value="AICTE" <?= $selected_board=='AICTE'?'selected':'' ?>>AICTE</option>
      </select>
    </label>
    <button type="submit">Show Exam Editor</button>
  </form>

<?php if ($subject_list): ?>
<form action="../php/save_internal_timetable.php" method="POST">
  <input type="hidden" name="semester" value="<?= htmlspecialchars($selected_semester) ?>">
  <input type="hidden" name="board" value="<?= htmlspecialchars($selected_board) ?>">

  <table class="editor-table">
    <tr>
      <th>Date</th>
      <th>Start Time</th>
      <th>End Time</th>
      <th>Subject</th>
      <th>Room</th>
    </tr>
    <?php for ($i=0; $i<6; $i++): ?>
    <tr>
      <td><input type="date" name="date[]"></td>
      <td><input type="time" name="start_time[]"></td>
      <td><input type="time" name="end_time[]"></td>
      <td>
        <select name="subject[]">
          <option value="">-- Subject --</option>
          <?php foreach ($subject_list as $s): ?>
            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </td>
      <td><input type="text" name="room[]" placeholder="e.g., R101"></td>
    </tr>
    <?php endfor; ?>
  </table>
  <br>
  <button type="submit">💾 Save Exam Timetable</button>
</form>
<?php endif; ?>
</div>
</body>
</html>
