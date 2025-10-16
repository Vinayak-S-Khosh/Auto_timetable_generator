<?php
session_start();
require 'db.php';

// ✅ HOD login check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    die("Access denied");
}

$hod_dept = $_SESSION['department'];
$class_semester = $_POST['semester'] ?? '';
$board = $_POST['board'] ?? '';
$subjects = $_POST['subject'] ?? [];
$teachers = $_POST['teacher'] ?? [];

if (!$class_semester || !$board) {
    header("Location: ../hod/add_regular_timetable.php?error=Missing+class+or+board");
    exit();
}

$class = $hod_dept . ' ' . $class_semester;

// Days and periods
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
$periods = [
    '1' => '9:00 – 10:00',
    '2' => '10:15 – 11:15',
    '3' => '11:20 – 12:20',
    '4' => '1:05 – 2:00',
    '5' => '2:05 – 3:00'
];

// ✅ Conflict check
$conflict = false;
$conflict_info = [];

foreach ($days as $day) {
    foreach ($periods as $pnum => $ptime) {
        $teacher_id = $teachers[$day][$pnum] ?? null;

        if (!empty($teacher_id)) {
            $stmt = $conn->prepare("SELECT class, board FROM timetable WHERE teacher_id=? AND day=? AND time=? AND class!=?");
            $stmt->bind_param("isss", $teacher_id, $day, $ptime, $class);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($conflict_class, $conflict_board);
                $stmt->fetch();

                // Get teacher name
                $tn = $conn->prepare("SELECT name FROM users WHERE id=?");
                $tn->bind_param("i", $teacher_id);
                $tn->execute();
                $tn->bind_result($teacher_name);
                $tn->fetch();
                $tn->close();

                $conflict_info = [
                    'teacher' => $teacher_name,
                    'day' => $day,
                    'time' => $ptime,
                    'existing_class' => $conflict_class,
                    'existing_board' => $conflict_board
                ];

                $stmt->close();
                $conflict = true;
                break 2; // exit both loops
            }
            $stmt->close();
        }
    }
}

if ($conflict) {
    $q = http_build_query([
        'error' => 'Clash found',
        'teacher' => $conflict_info['teacher'],
        'day' => $conflict_info['day'],
        'time' => $conflict_info['time'],
        'class' => $conflict_info['existing_class'],
        'board' => $conflict_info['existing_board'],
        'semester' => $class_semester,
        'board' => $board
    ]);
    header("Location: ../hod/add_regular_timetable.php?$q");
    exit();
}

// ✅ Delete old entries
$del = $conn->prepare("DELETE FROM timetable WHERE class=? AND board=?");
$del->bind_param("ss", $class, $board);
$del->execute();
$del->close();

// ✅ Insert new entries
$ins = $conn->prepare("INSERT INTO timetable (teacher_id, class, board, day, time, subject) VALUES (?, ?, ?, ?, ?, ?)");

foreach ($days as $day) {
    foreach ($periods as $pnum => $ptime) {
        $subject_id = $subjects[$day][$pnum] ?? '';
        $teacher_id = $teachers[$day][$pnum] ?? '';

        if (!empty($subject_id) || !empty($teacher_id)) {
            $teacher_id = !empty($teacher_id) ? $teacher_id : null;
            $ins->bind_param("isssss", $teacher_id, $class, $board, $day, $ptime, $subject_id);
            $ins->execute();
        }
    }
}
$ins->close();

// ✅ Log action
$log = $conn->prepare("INSERT INTO activity_log (user_id, action) VALUES (?, ?)");
$action = "Saved timetable for $class ($board)";
$log->bind_param("is", $_SESSION['user_id'], $action);
$log->execute();
$log->close();

$conn->close();

// ✅ Redirect to editor with success
header("Location: ../hod/add_regular_timetable.php?success=1&semester=" . urlencode($class_semester) . "&board=" . urlencode($board));
exit();
?>
