<?php
session_start();
require '../php/db.php';

// Only admins can access this
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}

// Fetch activity logs excluding login actions
$query = "
    SELECT a.user_id, a.action, a.timestamp, u.name 
    FROM activity_log a
    JOIN users u ON a.user_id = u.id
    WHERE LOWER(a.action) NOT LIKE '%logged in%'
      AND LOWER(a.action) NOT LIKE '%login%'
      AND LOWER(a.action) NOT LIKE '%signed in%'
    ORDER BY a.timestamp DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Log</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/navbar.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f9f9f9;
        }
        h1 {
            color: #003366;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px auto;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid #e0e0e0;
            text-align: left;
        }
        th {
            background: #003366;
            color: white;
        }
        tr:hover {
            background-color: #f2f8ff;
        }
        .top-nav {
            background-color: #003366;
            padding: 12px;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }
        .top-nav a {
            color: #fff;
            text-decoration: none;
            font-size: 18px;
        }
        .top-nav a:hover {
            color: #ffc107;
        }
    </style>
</head>
<body>

<div class="top-nav">
    <a href="../index.php" title="Home"><i class="fa fa-home"></i></a>
    <a href="admin_dashboard.php" title="Dashboard"><i class="fa fa-user"></i></a>
    <a href="../php/logout.php" title="Logout"><i class="fa fa-sign-out"></i></a>
</div>

<h1>📜 Activity Log</h1>

<table>
    <tr>
        <th>User ID</th>
        <th>User Name</th>
        <th>Action</th>
        <th>Timestamp</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars($row['user_id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['action']) ?></td>
            <td><?= htmlspecialchars($row['timestamp']) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
