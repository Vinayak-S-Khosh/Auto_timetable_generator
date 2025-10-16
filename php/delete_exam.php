<?php
session_start(); require 'db.php';
if (!isset($_SESSION['user_id'])||$_SESSION['role']!=='hod'){die("Unauthorized");}
$id=intval($_GET['id']??0);
$conn->query("DELETE FROM internal_exam_timetable WHERE id=$id");
header("Location: ../hod/view_internal_timetable.php");
?>
