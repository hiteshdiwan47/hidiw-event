<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_user();

$id = (int)($_GET['id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

$sql = "SELECT b.*, u.name, u.email, e.title, e.date, e.venue, e.price 
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN events e ON b.event_id = e.id
        WHERE b.id = ? AND b.user_id = ?";

// Prepare statement
$stmt = mysqli_prepare($conn, $sql);

// Bind parameters (i = integer, i)
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);

// Execute
mysqli_stmt_execute($stmt);

// Get result
$result = mysqli_stmt_get_result($stmt);

// Fetch single record
$bk = mysqli_fetch_assoc($result);

if (!$bk) { exit('Not found'); }

header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="receipt_' . $bk['receipt_no'] . '.txt"');

echo "Event Booking Receipt\n";
echo "---------------------\n";
echo "Receipt No: " . $bk['receipt_no'] . "\n";
echo "Name: " . $bk['name'] . "\n";
echo "Email: " . $bk['email'] . "\n";
echo "Event: " . $bk['title'] . "\n";
echo "Date: " . date('M d, Y', strtotime($bk['date'])) . "\n";
echo "Venue: " . $bk['venue'] . "\n";
echo "Price: ₹ " . number_format($bk['price'], 2) . "\n";
echo "Status: " . $bk['status'] . "\n";
echo "Booked On: " . $bk['booking_date'] . "\n";
