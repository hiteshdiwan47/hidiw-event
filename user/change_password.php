<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_user();

$err = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Current user ka record fetch karo
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id=?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($old, $user['password'])) {
        $err = "Old password incorrect.";
    } elseif ($new !== $confirm) {
        $err = "New password and confirm password do not match.";
    } else {
        $hash = password_hash($new, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->execute([$hash, $_SESSION['user_id']]);
        $success = "Password updated successfully!";
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="page-container">

    <div class="form">
        <h2>Change Password(User)</h2>

        <?php if ($err): ?>
            <p style="color:red;"><?= $err ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p style="color:green;"><?= $success ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="field">
                <label>Old Password</label>
                <input type="password" name="old_password" required>
            </div>

            <div class="field">
                <label>New Password</label>
                <input type="password" name="new_password" required>
            </div>

            <div class="field">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>

            <div class="actions">
                <button class="button" type="submit">Update Password</button>
            </div>
        </form>
    </div>

</div>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<style>
/* ---------- Basic Page Style ---------- */
/* ---------- Background ---------- */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;
    background-image: url("<?= BASE_URL ?>assets/images/background.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* ---------- Entire Page Wrapper ---------- */
.page-container {
    min-height: calc(100vh - 160px); /* nav + footer height adjust */
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px 15px;
}

/* ---------- Form Center Box ---------- */
.form {
    width: 420px;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    margin-bottom: 200px;
    margin-top:70px;
}

.form h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 22px;
    font-weight: bold;
}

/* ---------- Inputs ---------- */
.field {
    margin-bottom: 22px;
}

.field label {
    display: block;
    font-size: 14px;
    margin-bottom: 6px;
}

.field input {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
    transition: 0.2s ease;
}

.field input:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px #007bff55;
    outline: none;
}

/* ---------- Button ---------- */
.actions .button {
    width: 100%;
    padding: 12px;
    background: #007bff;
    border: none;
    color: #fff;
    font-size: 17px;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.2s ease;
}

.actions .button:hover {
    background: #0056b3;
}

/* ---------- Error / Success ---------- */
p[style="color:red;"],
p[style="color:green;"] {
    text-align: center;
    font-weight: bold;
    margin-bottom: 10px;
}

/* ---------- Responsive ---------- */
@media (max-width: 480px) {
    .form {
        width: 100%;
        padding: 20px;
    }
}
</style>
