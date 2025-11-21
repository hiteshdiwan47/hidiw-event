<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/mailer.php';
require_once __DIR__ . '/../includes/header.php';


$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if email exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($check);

    if ($user) {
        // Generate token
        $token = md5(time() . $email);

        // Save token in DB
        mysqli_query($conn, "UPDATE users SET reset_token='$token' WHERE email='$email'");

        // Create reset link
        $resetLink = "http://localhost/event-booking/user/reset_password.php?token=" . $token;

          // EMAIL SEND (Beginner Level)
        $subject = "Password Reset Request";
        $message = "Hello,\n\nClick the link below to reset your password:\n$resetLink\n\nRegards,\nEvent Booking Team";
        $headers = "From: no-reply@event.com";

    } else {
        $msg = "Email not found!";
    }
}

?>
<div class="form-container">

    <form method="POST" class="form-box">
        <h2>Forgot Password</h2>

        <input type="email" name="email" placeholder="Enter your email" required>

        <button type="submit">Send Reset Link</button>

        <p><?php echo $msg ?? ''; ?></p>
    </form>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
/* ==== PAGE BACKGROUND ==== */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* ==== CENTER BOX WRAPPER ==== */
.form-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 90vh;
}

/* ==== FORM BOX ==== */
.form-box {
    background: rgba(255, 255, 255, 0.9);
    width: 350px;
    padding: 25px;
    border-radius: 8px;
    box-sizing: border-box;
    text-align: center;
}

/* Heading */
.form-box h2 {
    margin-bottom: 20px;
    color: #2c3e50;
}

/* Input Field */
.form-box input[type="email"] {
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
    cursor: pointer;
    font-size: 15px;
}

.form-box button:hover {
    background: #2980b9;
}

/* Message */
.form-box p {
    margin-top: 15px;
    font-size: 14px;
    color: #e74c3c;
}

/* ==== RESPONSIVE ==== */
@media (max-width: 450px) {
    .form-box {
        width: 90%;
    }
}
</style>
