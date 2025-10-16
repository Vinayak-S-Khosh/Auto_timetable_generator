<?php
session_start();
require '../php/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}

// Fetch all unique departments
$course_query = "SELECT DISTINCT department FROM subjects ORDER BY department";
$course_result = mysqli_query($conn, $course_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Courses & Subjects</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="../css/admin_manage_courses.css">
    <link rel="stylesheet" href="../css/navbar.css">

</head>
<body>
<div class="top-nav">
    <a href="../index.php" title="Home"><i class="fa fa-home"></i></a>
    <a href="admin_dashboard.php" title="Dashboard"><i class="fa fa-user"></i></a>
    <a href="../php/logout.php" title="Logout"><i class="fa fa-sign-out"></i></a>
</div>
<div class="container">
    <h1>📚 Manage Courses & Subjects</h1>

    <div class="actions">
        <button id="addCourseBtn">+ Add Course</button>
    </div>

    <div class="course-list">
        <?php while ($course = mysqli_fetch_assoc($course_result)): ?>
            <div class="course-block">
                <div class="course-header">
                    <span class="toggle-arrow">▶</span>
                    <span class="course-name"><?= htmlspecialchars($course['department']) ?></span>
                    <button class="edit-course-btn" data-dept="<?= $course['department'] ?>">Edit</button>
                    <button class="delete-course-btn" data-dept="<?= $course['department'] ?>">Delete</button>
                    <button class="add-semester-btn" data-dept="<?= $course['department'] ?>">+ Add Semester</button>
                </div>

                <div class="semester-container">
                    <?php
                    $sem_query = "SELECT DISTINCT semester, board 
                                  FROM subjects 
                                  WHERE department = '{$course['department']}'
                                  ORDER BY semester";
                    $sem_result = mysqli_query($conn, $sem_query);
                    while ($sem = mysqli_fetch_assoc($sem_result)):
                    ?>
                        <div class="semester-block">
                            <div class="semester-header">
                                📘 <?= htmlspecialchars($sem['semester']) ?> (<?= htmlspecialchars($sem['board']) ?>)
                            </div>
                            <ul class="subject-list">
                                <?php
                                $subject_query = "SELECT * FROM subjects 
                                                  WHERE department = '{$course['department']}' 
                                                  AND semester = '{$sem['semester']}' 
                                                  AND board = '{$sem['board']}'
                                                  AND name != '-'";
                                $subject_result = mysqli_query($conn, $subject_query);
                                while ($subject = mysqli_fetch_assoc($subject_result)):
                                ?>
                                    <li>
                                        <?= htmlspecialchars($subject['name']) ?>
                                        <button class="edit-subject-btn" data-id="<?= $subject['id'] ?>">Edit</button>
                                        <button class="delete-subject-btn" data-id="<?= $subject['id'] ?>">Delete</button>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                            <button class="add-subject-btn"
                                    data-dept="<?= $course['department'] ?>"
                                    data-sem="<?= $sem['semester'] ?>"
                                    data-board="<?= $sem['board'] ?>">+ Add Subject</button>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include '../modals/manage_course_modals.php'; ?> <!-- if placed in /modals/ -->

<script src="../js/manage_courses.js"></script>
</body>
</html>
