<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>AI Interview Platform</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">
    <h2>AI Interview</h2>

    <div>
        <?php if(isset($_SESSION['user_id'])) { ?>
            <span>Hi, <?php echo $_SESSION['user_name']; ?> 👋</span>
            <a href="dashboard.php" style="margin-left:15px;">Dashboard</a>
            <a href="logout.php" style="margin-left:15px; color:red;">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="register.php" style="margin-left:15px;">Register</a>
        <?php } ?>
    </div>
</div>

<!-- ✅ ADD THIS PART -->
<script src="assets/js/script.js"></script>

</body>
</html>