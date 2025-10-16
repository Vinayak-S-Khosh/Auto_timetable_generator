<?php
include 'connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = $_POST["title"];
  $message = $_POST["message"];
  $posted_by = $_SESSION["user_id"];

  $stmt = $conn->prepare("INSERT INTO announcements (title, message, posted_by) VALUES (?, ?, ?)");
  $stmt->bind_param("ssi", $title, $message, $posted_by);
  $stmt->execute();

  echo "Announcement posted!";
}
?>