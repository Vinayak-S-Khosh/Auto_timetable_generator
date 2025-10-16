<?php
session_start();

// Prevent browser caching after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: /index.php"); // or to a generic login chooser page
    exit();
}

// ✅ Optional: if you want to force only specific roles per page,
// check like: if ($_SESSION['role'] !== 'teacher') { ... }
?>
