<?php
session_start();
require '../php/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    header("Location: ../login/login_hod.php");
    exit();
}

include '../partials/navbar.php';
$department = $_SESSION['department'] ?? '';

// Get selected semester & board from POST
$selected_semester = $_POST['semester'] ?? '';
$selected_board = $_POST['board'] ?? '';

// Fetch subjects for the selected semester and board
$subjects = [];
if ($selected_semester && $selected_board) {
    $stmt = $conn->prepare("
        SELECT id, name, periods_per_week, subject_type 
        FROM subjects 
        WHERE department = ? AND semester = ? AND board = ? AND name != '-'
        ORDER BY subject_type DESC, periods_per_week DESC
    ");
    $stmt->bind_param("sss", $department, $selected_semester, $selected_board);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
    $stmt->close();
}

// Fetch teachers
$teachers = [];
$stmt = $conn->prepare("SELECT id, name FROM users WHERE role = 'teacher' ORDER BY name");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $teachers[] = $row;
}
$stmt->close();

// Fetch existing assignments
$assignments = [];
if ($selected_semester && $selected_board) {
    $stmt = $conn->prepare("
        SELECT tsa.subject_id, tsa.teacher_id, s.name as subject_name, u.name as teacher_name
        FROM teacher_subject_assignments tsa
        JOIN subjects s ON tsa.subject_id = s.id
        JOIN users u ON tsa.teacher_id = u.id
        WHERE tsa.department = ? AND tsa.semester = ? AND tsa.board = ?
    ");
    $stmt->bind_param("sss", $department, $selected_semester, $selected_board);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $assignments[$row['subject_id']] = $row['teacher_id'];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Teachers to Subjects</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/navbar.css">
    <link rel="stylesheet" href="../css/assign_teacher.css">
</head>
<body>

<div class="container">
    <h1>👨‍🏫 Assign Teachers to Subjects</h1>
    
    <!-- Semester Selection Form -->
    <div class="selection-form">
        <form method="POST">
            <div class="form-group">
                <label for="semester">Select Semester:</label>
                <select name="semester" id="semester" required>
                    <option value="">-- Select Semester --</option>
                    <option value="1st Sem" <?= $selected_semester === '1st Sem' ? 'selected' : '' ?>>1st Sem</option>
                    <option value="2nd Sem" <?= $selected_semester === '2nd Sem' ? 'selected' : '' ?>>2nd Sem</option>
                    <option value="3rd Sem" <?= $selected_semester === '3rd Sem' ? 'selected' : '' ?>>3rd Sem</option>
                    <option value="4th Sem" <?= $selected_semester === '4th Sem' ? 'selected' : '' ?>>4th Sem</option>
                    <option value="5th Sem" <?= $selected_semester === '5th Sem' ? 'selected' : '' ?>>5th Sem</option>
                    <option value="6th Sem" <?= $selected_semester === '6th Sem' ? 'selected' : '' ?>>6th Sem</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="board">Select Board:</label>
                <select name="board" id="board" required>
                    <option value="">-- Select Board --</option>
                    <option value="MGU" <?= $selected_board === 'MGU' ? 'selected' : '' ?>>MGU</option>
                    <option value="AICTE" <?= $selected_board === 'AICTE' ? 'selected' : '' ?>>AICTE</option>
                </select>
            </div>
            
            <button type="submit" class="btn-primary">
                <i class="fas fa-search"></i> Load Subjects
            </button>
        </form>
    </div>

    <?php if ($selected_semester && $selected_board): ?>
        <div class="assignment-section">
            <h2>📚 Subjects for <?= htmlspecialchars($department) ?> <?= htmlspecialchars($selected_semester) ?> (<?= htmlspecialchars($selected_board) ?>)</h2>
            
            <?php if (empty($subjects)): ?>
                <div class="no-subjects">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>No subjects found for this semester and board. Please add subjects first.</p>
                </div>
            <?php else: ?>
                <form id="assignmentForm" method="POST" action="../php/save_teacher_assignments.php">
                    <input type="hidden" name="department" value="<?= htmlspecialchars($department) ?>">
                    <input type="hidden" name="semester" value="<?= htmlspecialchars($selected_semester) ?>">
                    <input type="hidden" name="board" value="<?= htmlspecialchars($selected_board) ?>">
                    
                    <div class="subjects-grid">
                        <?php foreach ($subjects as $subject): ?>
                            <div class="subject-card <?= $subject['subject_type'] ?>">
                                <div class="subject-header">
                                    <h3><?= htmlspecialchars($subject['name']) ?></h3>
                                    <span class="subject-type"><?= ucfirst($subject['subject_type']) ?></span>
                                    <span class="periods-badge"><?= $subject['periods_per_week'] ?> periods/week</span>
                                </div>
                                
                                <div class="teacher-assignment">
                                    <label for="teacher_<?= $subject['id'] ?>">Assign Teacher:</label>
                                    <select name="assignments[<?= $subject['id'] ?>]" id="teacher_<?= $subject['id'] ?>" required>
                                        <option value="">-- Select Teacher --</option>
                                        <?php foreach ($teachers as $teacher): ?>
                                            <option value="<?= $teacher['id'] ?>" 
                                                <?= isset($assignments[$subject['id']]) && $assignments[$subject['id']] == $teacher['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($teacher['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-success">
                            <i class="fas fa-save"></i> Save Assignments
                        </button>
                        <a href="dashboard.php" class="btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script>
// Form validation
document.getElementById('assignmentForm').addEventListener('submit', function(e) {
    const selects = document.querySelectorAll('select[name^="assignments"]');
    let allAssigned = true;
    
    selects.forEach(select => {
        if (!select.value) {
            allAssigned = false;
            select.style.borderColor = '#e74c3c';
        } else {
            select.style.borderColor = '#ddd';
        }
    });
    
    if (!allAssigned) {
        e.preventDefault();
        alert('Please assign teachers to all subjects before saving.');
    }
});

// Real-time validation
document.querySelectorAll('select[name^="assignments"]').forEach(select => {
    select.addEventListener('change', function() {
        if (this.value) {
            this.style.borderColor = '#27ae60';
        } else {
            this.style.borderColor = '#e74c3c';
        }
    });
});
</script>

</body>
</html>
