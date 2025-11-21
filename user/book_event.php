<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/mailer.php';

require_user();

// ------------------------------------------------------------
// 1) Get Event
// ------------------------------------------------------------
$id = (int)($_GET['id'] ?? 0);
$q = mysqli_query($conn, "SELECT * FROM events WHERE id = $id");
$evt = mysqli_fetch_assoc($q);

if (!$evt) {
    echo "Event not found!";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// ------------------------------------------------------------
// 2) Get Logged-in User Details
// ------------------------------------------------------------
$uid = $_SESSION['user_id'];
$userQ = mysqli_query($conn, "SELECT * FROM users WHERE id = $uid");
$user = mysqli_fetch_assoc($userQ);

$user_name  = $user['name'];
$user_email = $user['email'];

// Event variables for email
$event_title = $evt['title'];
$event_date  = $evt['date'];
$event_venue = $evt['venue'];

$info = '';
$err  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Generate receipt
    $receipt_no = generate_receipt_no();

    // Insert booking
    $sql = "INSERT INTO bookings (user_id, event_id, status, receipt_no)
            VALUES ('$uid', '$id', 'Pending', '$receipt_no')";

    if (mysqli_query($conn, $sql)) {

        // SEND EMAIL WITH RECEIPT PDF
        send_booking_email(
            $user_email,
            $user_name,
            $event_title,
            $event_date,
            $event_venue,
            $receipt_no
        );

        $info = "Booking successful. Receipt: $receipt_no";

        header("Location: " . BASE_URL . "user/events.php");
        exit;

    } else {
        $err = "Booking failed. Try again.";
    }
}
?>

<div class="form">
    <h2>Book: <?= sanitize($evt['title']) ?></h2>

    <?php if ($info): ?>
        <p class="msg success"><?= $info ?></p>
    <?php endif; ?>

    <?php if ($err): ?>
        <p class="msg error"><?= $err ?></p>
    <?php endif; ?>

    <form method="post">
        <p><strong>Date:</strong> <?= date('M d, Y', strtotime($evt['date'])) ?></p>
        <p><strong>Venue:</strong> <?= sanitize($evt['venue']) ?></p>
        <p><strong>Price:</strong> ₹ <?= number_format($evt['price'], 2) ?></p>

        <div class="actions">
            <button type="submit">Confirm Booking</button>
            <a class="secondary" href="<?= BASE_URL ?>user/event_view.php?id=<?= $evt['id'] ?>">Back</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<style>
   body {
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;
    background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    
}
.form {
    max-width: 450px;
    margin: 150px auto 270px auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
   
}

.form h2 {
    text-align: center;
    margin-bottom: 20px;
}

.msg {
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 15px;
}

.success {
    background: #d4edda;
    color: #155724;
}

.error {
    background: #f8d7da;
    color: #721c24;
}

.actions {
    margin-top: 20px;
    display: flex;
    gap: 10px;
    cursor: pointer;
}

.actions button,
.actions a {
    flex: 1;
    padding: 10px;
    text-align: center;
    background: #007bff;
    color: white;
    text-decoration: none;
    border: none;
    border-radius: 5px;
    cursor:pointer;
}

.actions a {
    background: #6c757d;
}

.actions button:hover {
    background: #0056b3;
}

.actions a:hover {
    background: #545b62;
}

/* Responsive */
@media (max-width: 480px) {
    .form {
        margin: 20px;
        padding: 15px;
    }

    .actions {
        flex-direction: column;
    }
}
</style>