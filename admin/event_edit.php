<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$result = mysqli_query($conn, "SELECT * FROM events WHERE id='$id'");
$event = mysqli_fetch_assoc($result);

if (!$event) {
    echo "<p>Event not found!</p>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $date = $_POST['date'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    $price = (float)($_POST['price'] ?? 0);

    $image_path = $event['image']; // default existing image
    if (isset($_FILES['image']) && $_FILES['image']['name']) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $upload_dir = __DIR__ . '/../assets/';
        $image_path = 'assets/images/' . $image_name;
        move_uploaded_file($image_tmp, $upload_dir . $image_name);
    }

    if (!$title || !$date || !$venue) {
        $err = "Title, Date, and Venue are required.";
    } else {
        $update = "UPDATE events SET title='$title', category='$category', description='$description', 
                   date='$date', venue='$venue', price='$price', image='$image_path' WHERE id='$id'";
        mysqli_query($conn, $update);
        header('Location: ' . BASE_URL . 'admin/events.php');
        exit;
    }
}
?>

<div class="form">
  <h2>Edit Event</h2>
  <?php if ($err) echo "<p style='color:red;'>$err</p>"; ?>
  <form method="post" enctype="multipart/form-data">
    <div class="field"><label>Title</label><input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>" required></div>
    <div class="field">
      <label>Category</label>
      <select name="category">
        <?php foreach (['Wedding','Birthday','Conference','Concert','Workshop','Other'] as $c) { ?>
          <option value="<?= $c ?>" <?= $event['category']==$c?'selected':'' ?>><?= $c ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="field"><label>Description</label><textarea name="description"><?= htmlspecialchars($event['description']) ?></textarea></div>
    <div class="field"><label>Date</label><input type="date" name="date" value="<?= $event['date'] ?>" required></div>
    <div class="field"><label>Venue</label><input type="text" name="venue" value="<?= htmlspecialchars($event['venue']) ?>" required></div>
    <div class="field"><label>Price</label><input type="number" step="0.01" name="price" value="<?= $event['price'] ?>"></div>
    <div class="field"><label>Image</label>
        <input type="file" name="image" accept="image/*">
        <?php if ($event['image']): ?>
            <br><img src="<?= $event['image'] ?>" style="width:100px;margin-top:5px;">
        <?php endif; ?>
    </div>
    <div class="actions"><button type="submit">Update Event</button></div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<style>
  /* Body & background */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;
    background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
display: block;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    color: #333;
}


/* Form container */
.form {
    max-width: 500px;
    margin: 50px auto 80px auto;
    background: #fff;
    padding: 30px 25px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* Form heading */
.form h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2c3e50;
}

/* Error message */
.form p {
    text-align: center;
    margin-bottom: 15px;
    color: #e74c3c;
    font-weight: bold;
}

/* Form fields */
.field {
    margin-bottom: 15px;
}

.field label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.field input[type="text"],
.field input[type="date"],
.field input[type="number"],
.field input[type="file"],
.field select,
.field textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
}

.field textarea {
    height: 100px;
    resize: vertical;
}

/* Image preview */
.field img {
    margin-top: 5px;
    border-radius: 5px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Actions / submit button */
.actions {
    text-align: center;
    margin-top: 20px;
}

.actions button {
    background: #3498db;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.3s;
}

.actions button:hover {
    background: #2980b9;
}

/* Responsive adjustments */
@media (max-width: 500px) {
    .form {
        margin: 20px;
        padding: 25px 20px;
    }
}

  </style>