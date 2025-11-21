<?php
// ==============================
// 1) REQUIRED FILES
// ==============================
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/mailer.php';
require_admin();


// ==============================
// 2) PROCESS STATUS UPDATE
// ==============================
if (isset($_GET['id']) && isset($_GET['status'])) {

    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $newStatus = mysqli_real_escape_string($conn, $_GET['status']);

    // Fetch booking
    $booking = mysqli_fetch_assoc(mysqli_query(
        $conn,
        "SELECT * FROM bookings WHERE id='$id'"
    ));

    if ($booking) {

        $user_id  = $booking['user_id'];
        $event_id = $booking['event_id'];
        $receipt  = $booking['receipt_no'];

        // Fetch user
        $user = mysqli_fetch_assoc(mysqli_query(
            $conn,
            "SELECT * FROM users WHERE id='$user_id'"
        ));

        // Fetch event
        $event = mysqli_fetch_assoc(mysqli_query(
            $conn,
            "SELECT * FROM events WHERE id='$event_id'"
        ));

        // Update booking status
        mysqli_query($conn, "UPDATE bookings SET status='$newStatus' WHERE id='$id'");

        // ================================
        // FIXED — EMAIL VARIABLES
        // ================================
        $user_email   = $user['email'];
        $user_name    = $user['name'];
        $event_title  = $event['title'];
        $event_date   = $event['date']; // correct column name
        $event_venue  = $event['venue'];

        // Generate NEW Receipt
        $receipt_new = "REC" . rand(10000, 99999);

        // ================================
        // SEND EMAIL
        // ================================
        send_booking_email($user_email, $user_name, $event_title, $event_date, $receipt_new, $event_venue);

        echo "<div class='alert success'>Booking updated and email sent!</div>";
    } else {
        echo "<div class='alert danger'>Booking not found!</div>";
    }
}
// ==============================
// 3) FETCH ALL BOOKINGS
// ==============================
$bookings = mysqli_query($conn, "SELECT  bookings.*, users.name AS uname, users.email AS uemail, events.title AS etitle, events.date AS edate, events.venue AS evenue
     FROM bookings
     JOIN users ON bookings.user_id = users.id
     JOIN events ON bookings.event_id = events.id
     ORDER BY bookings.id DESC");
?>

<!-- ==============================
     4) PAGE UI START
============================== -->
<div class= "booking-box">
<h2>Manage Bookings</h2>
<div class= "booking-row">
<table class="table">
    <thead>
        <tr>
            <th>Receipt</th>
            <th>User</th>
            <th>Event</th>
            <th>Event Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
</div>
<div class= "booking-body">
    <tbody>
        <?php while ($b = mysqli_fetch_assoc($bookings)): ?>
        <tr>
            <td><?= htmlspecialchars($b['receipt_no']) ?></td>

            <td>
                <?= htmlspecialchars($b['uname']) ?><br>
                <small>(<?= htmlspecialchars($b['uemail']) ?>)</small>
            </td>

            <td><?= htmlspecialchars($b['etitle']) ?></td>

            <td><?= htmlspecialchars($b['edate']) ?></td>

            <td>
                <span class="status <?= $b['status'] ?>">
                    <?= $b['status'] ?>
                </span>
            </td>

            <td>
                <a class="button" 
                   href="?id=<?= $b['id'] ?>&status=Approved"
                   <?= $b['status']=='Approved'?'style="opacity:0.5;pointer-events:none;"':'' ?>>
                   Approve
                </a>

                <a class="button secondary"
                   href="?id=<?= $b['id'] ?>&status=Rejected"
                   <?= $b['status']=='Rejected'?'style="opacity:0.5;pointer-events:none; background: red;"':'' ?>>
                   Reject
                </a>

                <a class="button secondary"
                   href="?id=<?= $b['id'] ?>&status=Cancelled"
                   <?= $b['status']=='Cancelled'?'style="opacity:0.5;pointer-events:none;"':'' ?>>
                   Cancel
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
        </div>
        </div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
/* ===============================
   BASIC PAGE STYLE
================================= */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-image: url('<?= BASE_URL ?>assets/images/background.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* ===============================
   MAIN BOX
================================= */
.booking-box {
    width: 100%;
    max-width: 900px;
    background: #fff;
    margin: 30px auto;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 0 5px rgba(0,0,0,0.1);
}

.booking-box h2 {
    text-align: center;
    font-size: 24px;
    margin-bottom: 10px;
    color: #333;
}

/* ===============================
   TABLE BASIC DESIGN
================================= */
.booking-row table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.booking-row table th {
    background: #3498db;
    color: white;
    padding: 10px;
    font-size: 15px;
    border: 1px solid #ddd;
}

.booking-row table td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
    font-size: 14px;
}

/* ===============================
   STATUS COLORS
================================= */
.status {
    padding: 4px 8px;
    border-radius: 4px;
    color: white;
}

.status.Pending { background: orange; }
.status.Approved { background: green; }
.status.Rejected { background: red; }
.status.Cancelled { background: gray; }

/* ===============================
   BUTTONS
================================= */
.button {
    background: #3498db;
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 13px;
    text-decoration: none;
    margin: 2px;
    display: inline-block;
}

.button.secondary {
    background: #555;
}

.button:hover {
    opacity: 0.8;
}

/* Disabled button look */
.button[style*="pointer-events:none"] {
    opacity: 0.5;
}

/* ===============================
   RESPONSIVE DESIGN (BEGINNER)
================================= */

/* Tablet */
@media (max-width: 768px) {
    .booking-box {
        padding: 10px;
    }

    .booking-row table th,
    .booking-row table td {
        font-size: 13px;
        padding: 8px;
    }
}

/* Mobile */
@media (max-width: 600px) {

    /* Table scroll for small screens */
    .booking-row {
        overflow-x: auto;
    }

    .booking-row table {
        width: 750px; /* scrollable table */
    }

    .booking-box h2 {
        font-size: 20px;
    }

    .button {
        padding: 4px 8px;
        font-size: 12px;
    }
}

</style>