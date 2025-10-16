<?php
session_start();
require 'db.php';

// Check if HOD logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    header("Location: ../login/login_hod.php");
    exit();
}

$department = $_SESSION['department'] ?? '';
$raw_semester = $_POST['semester'] ?? '';
$board = $_POST['board'] ?? '';

$semester = $department . ' ' . $raw_semester;  // e.g., BCA 4th Sem

$dates = $_POST['date'] ?? [];
$start_times = $_POST['start_time'] ?? [];
$end_times = $_POST['end_time'] ?? [];
$subjects = $_POST['subject'] ?? [];
$rooms = $_POST['room'] ?? [];

if ($department && $semester && $board) {
    $stmt = $conn->prepare("
        INSERT INTO internal_exam_timetable 
        (department, semester, board, date, start_time, end_time, subject_id, room)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    for ($i = 0; $i < count($dates); $i++) {
        $date = $dates[$i];
        $start = $start_times[$i];
        $end = $end_times[$i];
        $subject = $subjects[$i];
        $room = trim($rooms[$i]);

        if ($date && $start && $end && $subject && $room) {
            $stmt->bind_param("ssssssis", $department, $semester, $board, $date, $start, $end, $subject, $room);
            $stmt->execute();
        }
    }
    $stmt->close();
}
header("Location: ../hod/add_internal_timetable.php");
exit();
?>
