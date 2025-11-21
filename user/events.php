<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$category = sanitize($_GET['category'] ?? '');
$search   = sanitize($_GET['q'] ?? '');

$sql = "SELECT * FROM events WHERE 1=1";
$types = "";   // For bind_param types (s = string)
$params = [];

// Category filter
if (!empty($category)) {
    $sql .= " AND category = ?";
    $types .= "s";
    $params[] = $category;
}

// Search filter
if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR venue LIKE ?)";
    $types .= "ss";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY date ASC";

// Prepare statement
$stmt = mysqli_prepare($conn, $sql);

// Bind parameters if available
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

// Execute statement
mysqli_stmt_execute($stmt);

// Fetch result
$result = mysqli_stmt_get_result($stmt);

// Convert to array
$events = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<h2>Browse events</h2>
<div class="filter-bar">
  <form method="get">
    <select name="category">
      <option value="">All categories</option>
      <option <?= $category==='Wedding'?'selected':'' ?> value="Wedding">Wedding</option>
      <option <?= $category==='Birthday'?'selected':'' ?> value="Birthday">Birthday</option>
      <option <?= $category==='Conference'?'selected':'' ?> value="Conference">Conference</option>
      <option <?= $category==='Concert'?'selected':'' ?> value="Concert">Concert</option>
      <option <?= $category==='Workshop'?'selected':'' ?> value="Workshop">Workshop</option>
      <option <?= $category==='Other'?'selected':'' ?> value="Other">Other</option>
    </select>
    <input type="text" name="q" placeholder="Search by title or venue" value="<?= $search ?>">
    <button class="button" type="submit">Filter</button>
  </form>
</div>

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
  <?php if (empty($events)): ?>
    <p>No events found.</p>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<style>
/* General styles */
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

/* Section heading */
h2 {
    text-align: center;
    margin: 40px 0 20px;
    color: #dbe2eaff;
}

/* Filter bar */
.filter-bar {
    max-width: 1000px;
    margin: 0 auto 30px;
    padding: 0 20px;
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-bar select,
.filter-bar input[type="text"] {
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
}

.filter-bar button.button {
    background: #3498db;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s;
}

.filter-bar button.button:hover {
    background: #2980b9;
}

/* Card grid */
.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
    padding: 0 20px 40px;
}

/* Individual Card */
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

/* Responsive adjustments */
@media (max-width: 768px) {
    .filter-bar {
        flex-direction: column;
        align-items: center;
    }

    .filter-bar select,
    .filter-bar input[type="text"],
    .filter-bar button.button {
        width: 100%;
        max-width: 300px;
    }

    .card-grid {
        padding: 0 10px 30px;
        gap: 15px;
    }

    .card img {
        height: 160px;
    }
}
</style>