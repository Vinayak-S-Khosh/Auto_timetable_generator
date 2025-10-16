<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Login | College Timetable</title>
  <link rel="stylesheet" href="../css/login.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="login-container">
  <form action="../php/login.php" method="post" class="login-box">
    <h2>🎓 Student Login</h2>

    <input type="email" name="email" placeholder="Enter your email" required>
    <input type="password" name="password" id="password" placeholder="Enter your password" required>

    <label class="show-password">
      <input type="checkbox" onclick="togglePassword()"> Show Password
    </label>

    <input type="hidden" name="role" value="student">

    <button type="submit">Login</button>
    <p class="note">Only verified students can log in.</p>

    <script>
      function togglePassword() {
        const passwordField = document.getElementById("password");
        passwordField.type = (passwordField.type === "password") ? "text" : "password";
      }
    </script>
  </form>
</div>

</body>
</html>
