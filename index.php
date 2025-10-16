<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Timelytics - Smart College Timetable</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- AOS Animation Library -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!-- Harry Potter-inspired Font -->
  <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/home.css" />
</head>
<body>

  <div class="navbar">
    <div class="logo">
      <img src="images/Gemini_Generated_Image_fhazl3fhazl3fhaz.png" alt="Timelytics Logo" />
      <span>Timelytics</span>
    </div>
    <nav>
      <a href="#">Home</a>
      <a href="#features">Features</a>
      <a href="#roles">Logins</a>
      <a href="#about">About</a>
    </nav>
  </div>

  <div class="hero-section" data-aos="fade-up">
    <img src="images/Gemini_Generated_Image_fhazl3fhazl3fhaz-removebg-preview.png" alt="Timelytics Logo" class="hero-logo" />
    
    <p>Your smart solution for automated timetable management & academic collaboration.</p>
    <a href="#roles" class="cta-button">Get Started</a>
  </div>

  <section class="features-section" id="features">
    <h2 data-aos="fade-up">⚡ Features</h2>
    <div class="features-grid">
      <div class="feature-card" data-aos="fade-right">
        <h3>Auto Timetable</h3>
        <p>Generate optimized class schedules with ease and accuracy.</p>
      </div>
      <div class="feature-card" data-aos="fade-up">
        <h3>Feedback System</h3>
        <p>Let students share input on teaching and timing anonymously.</p>
      </div>
      <div class="feature-card" data-aos="fade-left">
        <h3>Role-based Access</h3>
        <p>Separate access for students, teachers, HODs, principals & admins.</p>
      </div>
    </div>
  </section>

  <section class="roles-section" id="roles">
    <h2 data-aos="fade-up">👥 Login As</h2>
    <div class="card-container">
      <a href="login/login_executive.php" class="role-card" data-aos="zoom-in">💼 Executive</a>
      <a href="login/login_principal.php" class="role-card" data-aos="zoom-in">🏫 Principal</a>
      <a href="login/login_hod.php" class="role-card" data-aos="zoom-in">🧑‍💼 HOD</a>
      <a href="login/login_teacher.php" class="role-card" data-aos="zoom-in">👩‍🏫 Teacher</a>
      <a href="login/login_student.php" class="role-card" data-aos="zoom-in">📚 Student</a>
      <a href="login/login_admin.php" class="role-card" data-aos="zoom-in">⚙️ Admin</a>

    </div>
  </section>

  <section class="about-section" id="about">
    <h2 data-aos="fade-up">📖 About Timelytics</h2>
    <p data-aos="fade-up">
      Timelytics is a centralized platform built to streamline and automate academic timetable generation while enabling effective management for all institutional roles. Developed as a mini-project, it features modern design and real functionality.
    </p>
  </section>

  <section class="testimonials-section" id="testimonials">
    <h2 data-aos="fade-up">💬 What They Say</h2>
    <div class="testimonials-grid">
      <div class="testimonial-card" data-aos="fade-right">
        <p>“Timelytics made it extremely easy to manage class schedules across all semesters. The interface is intuitive and time-saving.”</p>
        <h4>— HOD, BCA</h4>
      </div>
      <div class="testimonial-card" data-aos="fade-up">
        <p>“Thanks to the announcement section, we never miss important updates anymore. It keeps us always informed!”</p>
        <h4>— Student, Final Year</h4>
      </div>
      <div class="testimonial-card" data-aos="fade-left">
        <p>“The feedback system allows us to continuously improve our teaching by listening directly to students.”</p>
        <h4>— Teacher, BBA</h4>
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Timelytics. Built with ❤️ as a college mini project.</p>
  </footer>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
</body>
</html>
