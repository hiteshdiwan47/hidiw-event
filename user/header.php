<?php require_once '../includes/auth.php'; ?>
<div style="background:#555;color:#fff;padding:10px;">
<a href="index.php" style="color:#fff;margin-right:10px;">Home</a>
<a href="events.php" style="color:#fff;margin-right:10px;">Events</a>
<a href="my_bookings.php" style="color:#fff;margin-right:10px;">My Bookings</a>
<?php if(isset($_SESSION['user_id'])): ?>
<a href="logout.php" style="color:#fff;">Logout</a>
<?php else: ?>
<a href="login.php" style="color:#fff;">Login</a>
<a href="register.php" style="color:#fff;">Register</a>
<?php endif; ?>
</div><hr>
