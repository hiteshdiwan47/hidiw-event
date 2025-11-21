<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$events = mysqli_query($conn, "SELECT * FROM events ORDER BY date ASC");
?>
<div class= "event-box">
<h2>Manage events</h2>
<div class="actions" style="margin-bottom:1rem;">
  <a class="button" href="<?= BASE_URL ?>admin/event_add.php">Add event</a>
</div>
<table class="table">
  <thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Venue</th><th>Price</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($events as $e): ?>
      <tr>
        <td><?= htmlspecialchars($e['title']) ?></td>
        <td><?= $e['category'] ?></td>
        <td><?= $e['date'] ?></td>
        <td><?= htmlspecialchars($e['venue']) ?></td>
        <td>₹ <?= number_format($e['price'], 2) ?></td>
        <td>
          <a class="button" href="<?= BASE_URL ?>admin/event_edit.php?id=<?= $e['id'] ?>">Edit</a>
          <a class="button secondary" href="<?= BASE_URL ?>admin/event_delete.php?id=<?= $e['id'] ?>" onclick="return confirm('Delete this event?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
    </div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<style>
  /* General body styling */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;
    background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    justify-content: center;
    align-items: center;
}
.event-box {
    width: 100%;
    max-width: 900px;
    margin: 5px auto 20px auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
}
/* Page heading */
.event-box h2 {
    text-align: center;
    margin: 5px auto 12px auto;
    color: #2c3e50;
}

/* Action buttons above table */
.actions {
    text-align: center;
    margin-bottom: 20px;
}

.actions .button {
    background: #3498db;
    color: #fff;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 6px;
    transition: background 0.3s;
    font-size: 14px;
    margin: 5px;
}

.actions .button:hover {
    background: #2980b9;
}

/* Secondary button */
.actions .button.secondary {
    background: #e74c3c;
}

.actions .button.secondary:hover {
    background: #c0392b;
}

/* Table styling */
.table {
    width: 90%;
    margin: 0 auto 50px auto;
    border-collapse: collapse;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
}

.table thead {
    background: #3498db;
    color: #fff;
}

.table thead th {
    padding: 12px 15px;
    text-align: left;
}

.table tbody tr {
    border-bottom: 1px solid #eee;
    transition: background 0.3s;
}

.table tbody tr:hover {
    background: #f1f1f1;
}

.table tbody td {
    padding: 10px 15px;
}

/* Table action buttons */
.table tbody a.button {
    padding: 5px 10px;
    font-size: 12px;
    margin-right: 5px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table {
        width: 100%;
    }

    .table thead {
        display: none;
    }

    .table tbody tr {
        display: block;
        margin-bottom: 15px;
        border-bottom: 2px solid #eee;
    }

    .table tbody td {
        display: flex;
        justify-content: space-between;
        padding: 10px;
    }

    .table tbody td::before {
        content: attr(data-label);
        font-weight: bold;
        color: #555;
    }
}
</style>