<!-- login_admin.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login | College Timetable</title>
  <link rel="stylesheet" href="../css/login.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="login-container">
  <form action="../php/login.php" method="post" class="login-box">
    <h2>⚙️ Admin Login</h2>

    <input type="email" name="email" placeholder="Enter your email" required>
    <input type="password" name="password" id="password" placeholder="Enter your password" required>
    <input type="hidden" name="role" value="admin">

    <label class="show-password">
      <input type="checkbox" onclick="togglePassword()"> Show Password
    </label>

    <button type="submit">Login</button>
    <p class="note">Access restricted to system administrators.</p>
  </form>
</div>

<script>
function togglePassword() {
  const pwd = document.getElementById("password");
  pwd.type = (pwd.type === "password") ? "text" : "password";
}
</script>

</body>
</html>
