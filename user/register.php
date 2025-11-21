<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) {
        $err = 'Name, Email and Password are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Invalid email address.';
    } else {

        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $hash);

            if (mysqli_stmt_execute($stmt)) {
                flash_set('success', 'Registration successful. Please login.');
                header('Location: ' . BASE_URL . 'user/login.php');
                exit;
            } else {
                $err = 'Email already registered.';
            }
        } else {
            $err = 'Database error.';
        }
    }
}
?>

<div class="register-page">

    <div class="form-box">
        <h2>Create Account</h2>

        <?php if ($err): ?>
            <p class="error"><?= $err ?></p>
        <?php endif; ?>

        <form method="post">

            
                <label>Name</label>
                <input type="text" class="input-group" name="name" placeholder="Full Name" required>

          
                <label>Email</label>
                <input type="email"  class="input-group" name="email" placeholder="Enter Your Email" required>
   
          
                <label>Phone</label>
                <input type="text" class="input-group" name="phone" placeholder="Enter Your Phone" required>
     

      
                <label>Password</label>
                <input type="password" class="input-group" name="password" placeholder="Enter Password" required>
           

            <button type="submit" class="btn">Register</button>

            <p class="link">
                <a href="<?= BASE_URL ?>user/login.php">Already have an account?</a>
            </p>

        </form>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


<style>
   /* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: Arial, sans-serif;
}

/* PAGE WRAPPER */
.register-page {
  min-height: 100vh;
  width: 100%;
  background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
  background-size: cover;
  background-position: center;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
}

/* FORM BOX */
.form-box {
  width: 100%;
  max-width: 380px;
  background: #fff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(4px);
}

/* TITLE */
.form-box h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #34495e;
  font-size: 24px;
}

/* ERROR */
.error {
  background: #ffdddd;
  color: #c0392b;
  padding: 8px;
  border-radius: 5px;
  margin-bottom: 10px;
  text-align: center;
  font-weight: bold;
}


.form-label {
  font-weight: bold;
  margin-bottom: 5px;
 display:block;
}

.input-group{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    margin-bottom:15px;
    font-size:15px;
    outline:none;
    transition:0.2s;
}

.input-group:focus{
    border-color: #3498db;
    box-shadow:0 0 5px rgba(52,152,219,0.4);
}

/* BUTTON */
.btn {
  width: 100%;
  padding: 10px;
  background: #3498db;
  border: none;
  font-size: 16px;
  color: #fff;
  border-radius: 5px;
  cursor: pointer;
  margin-top: 5px;
}

.btn:hover {
  background: #2980b9;
}

/* FOOTER LINK */
.link {
  text-align: center;
  margin-top: 15px;
  font-size: 14px;
}

.link a {
  color: #3498db;
  text-decoration: none;
}

.link a:hover {
  text-decoration: underline;
}

/* MOBILE FRIENDLY */
@media (max-width: 480px) {
  .form-box {
    padding: 20px;
  }
}

</style>