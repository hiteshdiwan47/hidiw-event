<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_user(); // user must login

// Booking ID validate
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: my_bookings.php?error=invalid_id");
    exit;
}

$user_id = $_SESSION['user_id'];

// Prepare query (MySQLi)
$sql = "UPDATE bookings SET status='Cancelled' 
        WHERE id=? AND user_id=? AND status='Pending'";

$stmt = mysqli_prepare($conn, $sql);

// Bind parameters
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);

// Execute
mysqli_stmt_execute($stmt);

// Check rows affected
if (mysqli_stmt_affected_rows($stmt) > 0) {
    // Booking successfully cancelled
    header("Location: my_bookings.php?success=cancelled");
    exit;
} else {
    // Already cancelled OR not user's booking
    header("Location: my_bookings.php?error=not_allowed");
    exit;
}
?>
