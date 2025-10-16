<?php
// DEBUG: show errors during development (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Decide dashboard link based on role
$dashboard_link = '../index.php';

if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'teacher':
            $dashboard_link = '../teacher/dashboard.php';
            break;
        case 'hod':
            $dashboard_link = '../hod/dashboard.php';
            break;
        case 'student':
            $dashboard_link = '../student/dashboard.php';
            break;
        case 'principal':
            $dashboard_link = '../management/principal.php';
            break;
        case 'executive':
            $dashboard_link = '../management/executive.php';
            break;
         case 'admin':
            $dashboard_link = '../admin/admin_dashboard.php';
            break;
    }
}
?>
<!-- CSS -->
<link rel="stylesheet" href="../css/navbar.css">
<!--<link rel="stylesheet" href="../css/theme.css">-->

<div class="top-nav">
    <a href="../index.php" title="Go to Home"><i class="fa fa-home"></i></a>
    <a href="<?php echo $dashboard_link; ?>" title="Go to Dashboard"><i class="fa fa-user"></i></a>
    <!--<a href="javascript:void(0)" onclick="toggleTheme()" title="Toggle Theme">
   <i class="fa fa-moon toggle-theme-icon"></i>
</a>-->

    <a href="../php/logout.php" title="Logout"><i class="fa fa-sign-out"></i></a>
</div>

<!-- JS -->
<!--<script src="../js/theme_toggle.js"></script>-->
