<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

// Fetch all users
$result = mysqli_query($conn, "SELECT id, name, email, phone, created_at FROM users");

$users = [];
while($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}
?>

<style>
body {
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;
    background-image: url('<?= BASE_URL ?>assets/images/background.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
.view-box {
    width: 95%;
    max-width: 900px;
    margin: 5% auto 20% auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
}

/* Page Heading */
.view-box h2 {
    text-align: center;
    margin: 5px auto 10px auto;
    font-size: 28px;
    font-weight: 600;
    color: #2c3e50;
}

/* Table Container */
.table-container {
   width: 100%;
    border-collapse: collapse;
    background: white;
  
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #3498db;
    color: #fff;
    padding: 12px;
    font-size: 16px;
    text-align: left;
}

td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    font-size: 15px;
}

/* Row Hover */
tr:hover {
    background: #f4f4f9;
}

/* Responsive Mobile View */
@media (max-width: 600px) {
    table, thead, tbody, tr, td, th {
        display: block;
        width: 100%;
    }

    thead {
        display: none;
    }

    tbody tr {
        margin-bottom: 15px;
        background: #fff;
        padding: 10px;
        border-radius: 8px;
        box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
    }

    td {
        padding: 6px 0;
    }
}
</style>
<div class = "view-box">

<h2>Registered Users</h2>
<div class="table-container">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Joined</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= $user['name'] ?></td>
            <td><?= $user['email'] ?></td>
            <td><?= $user['phone'] ?></td>
            <td><?= $user['created_at'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
        </div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
