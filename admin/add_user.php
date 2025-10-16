<?php
session_start();
require '../php/db.php';

// ✅ Allow only admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login_admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Staff | Admin Panel</title>
  <link rel="stylesheet" href="../css/admin_add_user.css">
  <link rel="stylesheet" href="../css/navbar.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="top-nav">
  <a href="../index.php" title="Home"><i class="fa fa-home"></i></a>
  <a href="admin_dashboard.php" title="Dashboard"><i class="fa fa-user"></i></a>
  <a href="../php/logout.php" title="Logout"><i class="fa fa-sign-out"></i></a>
</div>

<div class="container">
  <h2>➕ Add New Staff</h2>
  
  <?php if (isset($_GET['error'])): ?>
    <div class="msg error">
      <?php
        switch ($_GET['error']) {
          case 'empty':
            echo "❗ Please fill in all required fields.";
            break;
          case 'exists':
            echo "⚠️ Email already exists. Use a different one.";
            break;
          case 'insert':
            echo "❌ Error adding user. Please try again.";
            break;
          default:
            echo "⚠️ Unknown error.";
        }
      ?>
    </div>
  <?php elseif (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div class="msg success">
      ✅ User added successfully!
    </div>
  <?php endif; ?>

  <form action="../php/process_add_user.php" method="POST">
    <label>Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="text" name="password" required>

    <label>Role</label>
    <select name="role" required>
      <option value="">Select Role</option>
      <option value="teacher">Teacher</option>
      <option value="hod">HOD</option>
      <option value="principal">Principal</option>
      <option value="executive">Executive</option>
      <option value="admin">Admin</option>
    </select>

    <label>Department</label>
    <input type="text" name="department" required>

    <button type="submit">Add User</button>
  </form>
</div>

</body>
</html>
