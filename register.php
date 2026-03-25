<?php
session_start();
include("includes/db.php");

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); // simple encryption

    // Check if email exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if(mysqli_num_rows($check) > 0){
        echo "Email already exists!";
    } else {
        mysqli_query($conn, "INSERT INTO users (name, email, password) VALUES ('$name','$email','$password')");
        echo "Registered successfully!";
        header("refresh:1;url=login.php");
    }
}
?>

<?php include("includes/header.php"); ?>

<div class="auth-box card">
    <h2>Register</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn" name="register">Register</button>
    </form>
</div>

<?php include("includes/footer.php"); ?>