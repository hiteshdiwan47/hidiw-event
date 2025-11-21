<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/config.php';

require_admin();

// Total Events
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM events");
$totEvents = mysqli_fetch_assoc($r)['c'];

// Total Bookings
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings");
$totBookings = mysqli_fetch_assoc($r)['c'];

// Total Users
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users");
$totUsers = mysqli_fetch_assoc($r)['c'];
?>

<div class="dashboard-box">

    <h2>Admin Dashboard</h2>

    <div class="dashboard-row">

        <!-- LEFT SIDE CARDS -->
        <div class="cards">

            <div class="card">
                <p>Total Events</p>
                <h3><?= $totEvents ?></h3>
            </div>

            <div class="card">
                <p>Total Bookings</p>
                <h3><?= $totBookings ?></h3>
            </div>

            <div class="card">
                <p>Total Users</p>
                <h3><?= $totUsers ?></h3>
            </div>

        </div>

        <!-- RIGHT SIDE BUTTONS -->
        <div class="buttons">
            <a href="<?= BASE_URL ?>admin/events.php" class="btn">Manage Events</a>
            <a href="<?= BASE_URL ?>admin/bookings.php" class="btn">Manage Bookings</a>
            <a href="<?= BASE_URL ?>admin/users.php" class="btn">View Users</a>
            <a href="<?= BASE_URL ?>admin/logout.php" class="btn logout">Logout</a>
        </div>

    </div>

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

/* OUTER BOX */
.dashboard-box {
    width: 95%;
    max-width: 900px;
    margin: 5% auto 20% auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
}

/* HEADING */
.dashboard-box h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2c3e50;
}

/* ROW = CARDS LEFT + BUTTONS RIGHT */
.dashboard-row {
    display: flex;
    gap: 20px;
}

/* LEFT SIDE CARDS */
.cards {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.card {
    background: #f4f4f4;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    box-shadow: 0 0 5px rgba(0,0,0,0.1);
}

.card h3 {
    margin-top: 8px;
    font-size: 24px;
    color: #3498db;
}

/* RIGHT SIDE BUTTONS */
.buttons {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.btn {
    background: #3498db;
    color: #fff;
    padding: 12px;
    border-radius: 6px;
    text-align: center;
    display: block;
    text-decoration: none;
    font-size: 15px;
}

.btn:hover {
    background: #2980b9;
}

.logout {
    background: #e74c3c;
}

.logout:hover {
    background: #c0392b;
}

/* RESPONSIVE */
@media (max-width: 700px) {
    .dashboard-row {
        flex-direction: column;
    }
}
</style>
