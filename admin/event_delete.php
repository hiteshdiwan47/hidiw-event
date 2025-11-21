<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

// Get ID from URL
$id = (int)$_GET['id'];

// Delete query
mysqli_query($conn, "DELETE FROM events WHERE id = $id");

// Redirect back
header("Location: " . BASE_URL . "admin/events.php");
exit;
