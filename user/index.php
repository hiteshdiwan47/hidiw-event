<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Load recent events

require_once __DIR__ . '/../includes/db.php';

// Prepare statement
$stmt = mysqli_prepare($conn, "SELECT * FROM events ORDER BY date ASC LIMIT 6");

// Execute
mysqli_stmt_execute($stmt);

// Get result
$result = mysqli_stmt_get_result($stmt);

// Fetch all rows as associative array
$events = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EMS</title>
  <style>
    /* General styles */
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

/* Hero section */
.hero {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 60px;
  background: linear-gradient(135deg, #3498db, #2ecc71);
  color: #fff;
}

.hero h1 {
  font-size: 2.2rem;
  margin-bottom: 15px;
}

.hero p {
  font-size: 1rem;
  margin-bottom: 20px;
  max-width: 400px;
}

.hero .button {
  background: #fff;
  color: #3498db;
  padding: 12px 20px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: bold;
  transition: background 0.3s, color 0.3s;
}

.hero .button:hover {
  background: #2980b9;
  color: #fff;
}

.hero img {
  max-width: 400px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* Section heading */
h2 {
  text-align: center;
  margin: 40px 0 20px;
  color: #9bc3ebff;
}

/* Card grid */
.card-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 20px;
  padding: 0 40px 40px;
}

/* Card */
.card {
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transition: transform 0.3s;
}

.card:hover {
  transform: translateY(-5px);
}

.card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
}

.card .content {
  padding: 15px;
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

.card .title {
  font-size: 1.2rem;
  font-weight: bold;
  margin-bottom: 8px;
  color: #2c3e50;
}

.card .meta {
  font-size: 0.9rem;
  color: #777;
  margin-bottom: 6px;
}

/* Actions */
.card .actions {
  margin-top: 10px;
}

.card .actions .button {
  display: inline-block;
  background: #2ecc71;
  color: #fff;
  padding: 8px 14px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 14px;
  transition: background 0.3s;
}

.card .actions .button:hover {
  background: #27ae60;
}


</style>
</head>
<body>
<section class="hero">
  <div>
    <h1>Find and book events effortlessly</h1>
    <p>Browse curated events across Weddings, Birthdays, Conferences and more. Secure, simple booking with instant email confirmation.</p>
    <a class="button" href="<?= BASE_URL ?>user/events.php">Browse events</a>
  </div>
  <img src="<?= BASE_URL ?>assets/images/banner.jpg" alt="Events banner">
</section>

<h2>Upcoming events</h2>
<div class="card-grid">
  <?php foreach ($events as $evt): ?>
    <div class="card">
      <img src="<?= BASE_URL . $evt['image'] ?>" alt="<?= sanitize($evt['title']) ?>">
      <div class="content">
        <span class="badge"><?= $evt['category'] ?></span>
        <div class="title"><?= sanitize($evt['title']) ?></div>
        <div class="meta"><?= date('M d, Y', strtotime($evt['date'])) ?> • <?= sanitize($evt['venue']) ?></div>
        <div class="meta">₹ <?= number_format($evt['price'], 2) ?></div>
        <div class="actions">
          <a class="button" href="<?= BASE_URL ?>user/event_view.php?id=<?= $evt['id'] ?>">View</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>