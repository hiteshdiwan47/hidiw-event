<?php
require_once __DIR__ . '/../includes/auth.php';
define('BASE_URL', 'http://localhost/event-booking/');

// Start session if not started already
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Destroy all session data
session_unset();
session_destroy();

// Redirect to admin login page
header('Location: ' . BASE_URL . 'admin/index.php');
exit;
?>
