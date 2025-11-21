<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/mailer.php';
require_once __DIR__ . '/../includes/header.php';


$token = $_GET['token'] ?? '';
$msg = '';

if (!$token) {
    echo "Invalid token!";
    exit;
}

$check = mysqli_query($conn, "SELECT * FROM users WHERE reset_token='$token'");
$user = mysqli_fetch_assoc($check);

if (!$user) {
    echo "Invalid or expired token!";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!$password || !$confirm) {
        $msg = "Please fill both fields.";
    } elseif ($password !== $confirm) {
        $msg = "Passwords do not match!";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        mysqli_query($conn, "UPDATE users SET password='$hash', reset_token=NULL WHERE id=" . $user['id']);
        $msg = "Password reset successful. <a href='login.php'>Login here</a>";
    }
}
?>
<div class="form-container">

    <form method="POST" class="form-box">
        <h2>Reset Password</h2>

        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="confirm" placeholder="Confirm Password" required>

        <button type="submit">Reset Password</button>

        <p><?php echo $msg ?? ""; ?></p>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </form>

</div>

<style>
/* ==== PAGE BACKGROUND ==== */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;
    background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* ==== CENTER WRAPPER ==== */
.form-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 90vh;
}

/* ==== FORM BOX ==== */
.form-box {
    width: 350px;
    background: rgba(255, 255, 255, 0.9);
    padding: 25px;
    text-align: center;
    border-radius: 8px;
    box-sizing: border-box;
}

/* Heading */
.form-box h2 {
    margin-bottom: 20px;
    color: #2c3e50;
}

/* Input Fields */
.form-box input[type="password"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

/* Submit Button */
.form-box button {
    width: 100%;
    padding: 12px;
    background: #3498db;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

.form-box button:hover {
    background: #2980b9;
}

/* Message */
.form-box p {
    margin-top: 12px;
    color: #e74c3c;
    font-size: 14px;
}

/* ==== RESPONSIVE ==== */
@media (max-width: 450px) {
    .form-box {
        width: 90%;
    }
}
</style>


