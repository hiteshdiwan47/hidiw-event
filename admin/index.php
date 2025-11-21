<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $err = 'Email and Password are required.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM admins WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($result);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header("Location: " . BASE_URL . "admin/dashboard.php");
            exit;
        } else {
            $err = 'Invalid credentials.';
        }
    }
}
?>
<body>

<div class="login-wrapper">

    <div class="login-card">
        <h2>Admin Login</h2>

        <?php if ($err): ?>
            <div class="alert-box"><?= $err ?></div>
        <?php endif; ?>

        <form method="post">

            <label for="email" class="form-label">Email Address</label>
            <input type="email" name="email" id="email" class="input-box" placeholder="Enter your email" required>

            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="input-box" placeholder="Enter your password" required>

            <button type="submit" class="login-btn">Login</button>

            <div class="forgot">
                <a href="<?= BASE_URL ?>admin/forgot_password.php">Forgot Password?</a>
            </div>
        </form>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>

/* ---------------- GLOBAL ---------------- */
body{
    margin:0;
    padding:0;
    font-family: Arial, Helvetica, sans-serif;
    background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* Wrapper for vertical centering */
.login-wrapper{
    min-height:75vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
    margin: 5px auto 70px auto;
}

/* ---------------- LOGIN BOX ---------------- */
.login-card{
    width:100%;
    max-width:420px;
    background:#ffffff;
    padding:30px 25px;
    border-radius:12px;
    box-shadow:0 4px 8px rgba(0,0,0,0.15);
    backdrop-filter: blur(5px);
}

/* Heading */
.login-card h2{
    text-align:center;
    color:#2c3e50;
    margin-bottom:20px;
}

/* Alert */
.alert-box{
    background: #ffdddd;
    color: #b30000;
    padding:10px;
    border-radius:5px;
    text-align:center;
    margin-bottom:15px;
    font-size:14px;
}

/* Label */
.form-label{
    font-weight:bold;
    margin-bottom:5px;
}

/* Inputs */
.input-box{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    margin-bottom:15px;
    font-size:15px;
    outline:none;
    transition:0.2s;
}

.input-box:focus{
    border-color: #3498db;
    box-shadow:0 0 5px rgba(52,152,219,0.4);
}

/* Login Button */
.login-btn{
    width:100%;
    padding:12px;
    background: #3498db;
    border:none;
    color: #fff;
    font-size:16px;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

.login-btn:hover{
    background: #2980b9;
}

/* Forgot link */
.forgot{
    text-align:center;
    margin-top:12px;
}

.forgot a{
    color: #3498db;
    text-decoration:none;
}

.forgot a:hover{
    text-decoration:underline;
}

/* ---------------- RESPONSIVE ---------------- */
@media(max-width:480px){
    .login-card{
        padding:25px 18px;
    }
}
</style>
