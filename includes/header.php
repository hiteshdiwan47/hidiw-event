<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= APP_NAME ?></title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Main CSS -->
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
<link rel="icon" type="image/png" href="logo1.png">
       <link rel="icon" type="image/png" href="https://via.placeholder.com/40x40.png?text= EMS by HiDiw">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" type="image/png"  href="logo1.phg">
   
</head>

<body>

<header class="header">
    <div class="container">

        <!-- LOGO -->
        <a href="<?= BASE_URL ?>user/index.php" class="logo">
            <img src="<?= BASE_URL ?>assets/images/style.png" alt="EMS Logo">

            <span>Event Management by HiDiw</span>
        </a>

        <!-- HAMBURGER ICON -->
        <div class="hamburger" id="hamburger">
      <i class="fa-solid fa-bars"></i>
      <i class="fa-solid fa-xmark"></i>
    </div>


        <!-- NAVIGATION -->
        <nav  class= "menu">
            <ul>
                <li><a href="<?= BASE_URL ?>user/events.php">Events</a></li>

                <?php if (is_logged_in_user()): ?>
                    <li><a href="<?= BASE_URL ?>user/my_bookings.php">My Bookings</a></li>
                    <li><a href="<?= BASE_URL ?>user/change_password.php">User Change Password</a></li>
                    <li><a href="<?= BASE_URL ?>user/logout.php">Logout</a></li>

                <?php else: ?>
                    <li><a href="<?= BASE_URL ?>user/login.php">Login</a></li>
                    <li><a class="signup-btn" href="<?= BASE_URL ?>user/register.php">Sign Up</a></li>
                <?php endif; ?>

                <?php if (is_logged_in_admin()): ?>
                    <li><a href="<?= BASE_URL ?>admin/dashboard.php">Admin Panel</a></li>
                    <li><a href="<?= BASE_URL ?>admin/change_password.php">Admin Change Password</a></li>
                    <li><a href="<?= BASE_URL ?>admin/logout.php">Admin Logout</a></li>
                <?php else: ?>
                    <li><a href="<?= BASE_URL ?>admin/index.php">Admin Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>

    </div>
</header>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>

</body>
</html>
