<?php
session_start();
require '../php/db.php';

// Check if principal or executive
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['principal','executive'])) {
    die("Access denied.");
}
include '../partials/navbar.php';
// Fetch activity logs: left join so anonymous logs (without user_id) still show
$res = $conn->query("
  SELECT activity_log.*, users.name AS user_name, users.role
  FROM activity_log
  LEFT JOIN users ON activity_log.user_id = users.id
  WHERE action <> 'Login'
  ORDER BY activity_log.created_at DESC
");
$logs = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Activity Log</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/navbar.css">
<link rel="stylesheet" href="../css/view_activity_log.css">
</head>
<body>
<h2>📋 Activity Log</h2>
<table>
  <tr>
    <th>User Name</th>
    <th>Role</th>
    <th>Action</th>
    <th>Timestamp</th>
  </tr>
  <?php foreach ($logs as $row): ?>
  <tr>
    <td><?= htmlspecialchars($row['user_name'] ?? '-') ?></td>
    <td><?= htmlspecialchars($row['role'] ?? '-') ?></td>
    <td><?= htmlspecialchars($row['action']) ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
