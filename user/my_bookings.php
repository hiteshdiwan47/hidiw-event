<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_user();

$user_id = $_SESSION['user_id'];

// Prepare SQL (JOIN + ORDER)
$sql = "SELECT b.*, e.title, e.date, e.venue, e.price 
        FROM bookings b 
        JOIN events e ON b.event_id = e.id 
        WHERE b.user_id = ? 
        ORDER BY b.booking_date DESC";

// Prepare statement
$stmt = mysqli_prepare($conn, $sql);

// Bind user ID
mysqli_stmt_bind_param($stmt, "i", $user_id);

// Execute statement
mysqli_stmt_execute($stmt);

// Get result
$result = mysqli_stmt_get_result($stmt);

// Fetch all bookings
$bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<div class= "mybooking-box">
<h2 >My bookings</h2>
<table class="book-table">
  <thead>
    <tr>
      <th>Receipt</th>
      <th>Event</th>
      <th>Date</th>
      <th>Venue</th>
      <th>Price</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
        <?php if(mysqli_num_rows($result) > 0): ?>
            
               <?php foreach ($bookings as $row): ?>
                <tr>
                    <td><?php echo sanitize($row['receipt_no']); ?></td>
                    <td><?php echo sanitize($row['title']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                    <td><?php echo sanitize($row['venue']); ?></td>
                    <td>₹ <?php echo number_format($row['price'], 2); ?></td>

                    <td>
                        <span class="status <?php echo $row['status']; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>

                    <td>
                        <a class="btn" href="<?php echo BASE_URL; ?>user/download_receipt.php?id=<?php echo $row['id']; ?>">Download</a>

                        <?php if($row['status'] == 'Pending'): ?>
                            <a class="btn cancel" 
                               href="<?php echo BASE_URL; ?>user/cancel_booking.php?id=<?php echo $row['id']; ?>">
                               Cancel
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>
            <tr><td colspan="7">No bookings found.</td></tr>

        <?php endif; ?>
    </tbody>
</table>
        </div>
<?php include '../includes/footer.php'; ?>
<style>
  body {
  margin: 0;
  padding: 0;
  font-family: Arial, Helvetica, sans-serif;
  background: rgba(255, 255, 255, 0.3s);
  color: #333;
   background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
    background-size: cover;
    background-repeat: no-repeat;
}
  /* Heading */
.mybooking-box {
    width: 100%;
    max-width: 900px;
    background: #fff;
    margin: 30px auto;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 0 5px rgba(0,0,0,0.1);
}

.mybooking-box h2 {
    text-align: center;
    font-size: 24px;
    margin-bottom: 10px;
   color: #2c3e50;
}
/* Table */
.book-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px auto;
    background: #fff;
    
}

.book-table th,
.book-table td {
    padding: 12px;
    border: 1px solid #000000;
    text-align: center;
}

.book-table th {
    background: #3498db;
    font-weight: bold;
}

/* Status colors */
.status {
    padding: 5px 10px;
    border-radius: 4px;
}

.status.Pending {
    background: orange;
    color: white;
}

.status.Confirmed {
    background: green;
    color: white;
}

.status.Cancelled {
    background: red;
    color: white;
}

/* Buttons */
.btn {
    padding: 6px 12px;
    background: #007bff;
    color: #fff;
    border-radius: 4px;
    text-decoration: none;
    font-size: 14px;
}

.btn:hover {
    background: #0056b3;
}

.btn.cancel {
    background: #ff4d4d;
}

.btn.cancel:hover {
    background: #cc0000;
}

  </style>