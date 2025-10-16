<?php
session_start();
require '../php/db.php';

// Access control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}

// Get user ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request.");
}

$user_id = intval($_GET['id']);

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role != 'student'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User | Admin</title>
    <link rel="stylesheet" href="../css/form_admin.css">
</head>
<body>

<div class="form-container">
    <h2>✏️ Edit User</h2>

    <form action="../php/update_user.php" method="post">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">

        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="teacher" <?= $user['role'] === 'teacher' ? 'selected' : '' ?>>Teacher</option>
            <option value="hod" <?= $user['role'] === 'hod' ? 'selected' : '' ?>>HOD</option>
            <option value="principal" <?= $user['role'] === 'principal' ? 'selected' : '' ?>>Principal</option>
            <option value="executive" <?= $user['role'] === 'executive' ? 'selected' : '' ?>>Executive</option>
            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>

        <label>Department:</label>
        <input type="text" name="department" value="<?= htmlspecialchars($user['department']) ?>" required>

        <button type="submit">Update</button>
        <a href="manage_users.php" class="cancel-link">Cancel</a>
    </form>
</div>

</body>
</html>
