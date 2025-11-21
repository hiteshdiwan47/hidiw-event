<?php
require_once __DIR__ . '/config.php';

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'event_booking';  // FIXED

/* MySQLi connection */
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

