<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$success = flash_get('success');
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $err = 'Email and Password are required.';
    } else {

        $stmt = mysqli_prepare($conn, "SELECT id, name, email, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $row['password'])) {

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];

                header("Location: " . BASE_URL . "user/index.php");
                exit;

            } else {
                $err = 'Invalid credentials.';
            }

        } else {
            $err = 'User not found.';
        }
    }
}
?>

<div class="form-box">
  <h2>User Login</h2>

  <?php if ($success): ?>
      <p class="success"><?= $success ?></p>
  <?php endif; ?>

  <?php if ($err): ?>
      <p class="error"><?= $err ?></p>
  <?php endif; ?>

  <form method="post">

    <label>Email</label>
    <input type="email" class="input-box" name="email" placeholder="Enter Your Email"required>

    <label>Password</label>
    <input type="password"class="input-box" name="password" placeholder=" Enter Your Password" required>

    <button type="submit" class="btn">Login</button>

    <p class="links">
      <a href="<?= BASE_URL ?>user/register.php">Create account</a>
      <a href="forgot_password.php">Forgot Password?</a>
    </p>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
/* Background setup */
/* Background setup */
body {
  margin: 0;
  padding: 0;
  font-family: Arial, sans-serif;
  min-height: 100vh;
  background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
  background-size: cover;
  background-repeat: no-repeat;
  display: flex;
  flex-direction: column;
}

/* Box */
.form-box {
    width: 100%;
    max-width: 380px;
    background: #fff;
    margin: 120px auto; 
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 0px 8px rgba(0,0,0,0.3);
}

/* Heading */
.form-box h2 {
    text-align: center;
    margin-bottom: 15px;
    color: #2c3e50;
}

/* Errors */
.error {
    color: red;
    text-align: center;
    font-size: 14px;
    margin-bottom: 10px;
}

.success {
    color: green;
    text-align: center;
    font-size: 14px;
    margin-bottom: 10px;
}

/* Input */
label {
    font-size: 14px;
    margin-bottom: 5px;
    
    font-weight: bold;
}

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
/* Button */
.btn {
    width: 100%;
    padding: 10px;
    background: #007bff;
    border: none;
    color: #fff;
    border-radius: 5px;
    margin-top: 5px;
    cursor: pointer;
}

.btn:hover {
    background: #2980b9;
}

/* Links */
.links {
    text-align: center;
    margin-top: 15px;
}

.links a {
    text-decoration: none;
    display: block;
    font-size: 14px;
    padding: 5px 0;
    color: #3498db;
}

.links a:hover {
    text-decoration: underline;
     
}

/* Footer always bottom */
footer {
    margin-top: auto;
}

</style>