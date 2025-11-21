<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

// If no ID given
if ($id <= 0) {
    echo "<p>Invalid event ID.</p>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// Prepare statement
$stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

// Get result
$result = mysqli_stmt_get_result($stmt);
$evt = mysqli_fetch_assoc($result);

// Check if event exists
if (!$evt) {
    echo "<p>Event not found.</p>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// NOW evt contains full event data
?>

<div class="card">
  <img src="<?= BASE_URL . $evt['image'] ?>" alt="<?= sanitize($evt['title']) ?>">
  <div class="content">
    <span class="badge"><?= $evt['category'] ?></span>
    <h2><?= sanitize($evt['title']) ?></h2>
    <p class="meta"><?= date('M d, Y', strtotime($evt['date'])) ?> . <?= sanitize($evt['venue']) ?></p>
    <p><?= nl2br(sanitize($evt['description'])) ?></p>
    <p><strong>Price:</strong> ₹ <?= number_format($evt['price'], 2) ?></p>
    <div class="actions">
      <a class="button" href="<?= BASE_URL ?>user/book_event.php?id=<?= $evt['id'] ?>">Book now</a>
      <a class="button secondary" href="<?= BASE_URL ?>user/events.php">Back to events</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<style>
  /* General page styles */
body {
    margin: 0;
  padding: 0;
  font-family: Arial, Helvetica, sans-serif;
  background: rgba(255, 255, 255, 1);
  color: #333;
   background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
    background-size: cover;
    background-repeat: no-repeat;
}

/* Event card */
.card {
    max-width: 500px;
    margin: 40px auto;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 20px;
}

.card img {
    width: 100%;
    height: auto;
    border-radius: 10px;
    margin-bottom: 20px;
    object-fit: cover;
}

/* Content inside card */
.card .content {
    padding: 0 10px;
}

.card .badge {
    display: inline-block;
    background: #3498db;
    color: #fff;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    margin-bottom: 10px;
}

.card h2 {
    font-size: 1.8rem;
    margin-bottom: 10px;
    color: #2c3e50;
}

.card .meta {
    font-size: 0.9rem;
    color: #777;
    margin-bottom: 15px;
}

.card p {
    line-height: 1.6;
    margin-bottom: 15px;
}

/* Action buttons */
.card .actions {
    margin-top: 20px;
}

.card .actions .button {
    display: inline-block;
    background: #2ecc71;
    color: #fff;
    padding: 10px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    margin-right: 10px;
    transition: background 0.3s;
}

.card .actions .button:hover {
    background: #27ae60;
}

.card .actions .button.secondary {
    background: #3498db;
}

.card .actions .button.secondary:hover {
    background: #2980b9;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card {
        margin: 20px;
        padding: 15px;
    }

    .card h2 {
        font-size: 1.5rem;
    }

    .card .actions .button {
        width: 100%;
        text-align: center;
        margin-bottom: 10px;
    }
}
</style>