<?php
session_start();
require '../php/db.php';

// Allow only admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}

// Fetch staff users (excluding students)
$query = "SELECT id, name, email, role, department FROM users WHERE role IN ('teacher', 'hod', 'principal', 'executive', 'admin') ORDER BY role";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="../css/admin_manage_users.css">
    <link rel="stylesheet" href="../css/navbar.css">
</head>
<body>

<div class="top-nav">
    <a href="../index.php" title="Home"><i class="fa fa-home"></i></a>
    <a href="admin_dashboard.php" title="Dashboard"><i class="fa fa-user"></i></a>
    <a href="../php/logout.php" title="Logout"><i class="fa fa-sign-out"></i></a>
</div>

<div class="container">
    <h2>👥 Manage Staff Users</h2>
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div class="success-message">
        ✅ New user added successfully!
    </div>
<?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sn = 1;
            while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $sn++ ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= ucfirst($row['role']) ?></td>
                    <td><?= htmlspecialchars($row['department']) ?></td>
                    <td>
                        <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
                        <a href="../php/delete_user.php?id=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Are you sure to delete this user?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
