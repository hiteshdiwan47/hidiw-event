<?php
session_start();  
require_once __DIR__ . '/../includes/config.php';


          // Always start session first
require_once __DIR__ . '/../includes/auth.php';

// Clear all session variables
session_unset();

// Destroy session completely
session_destroy();

// Redirect to login page or home page
header('Location: ' . BASE_URL . 'user/index.php');
exit;
