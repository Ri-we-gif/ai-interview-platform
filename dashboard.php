<?php
session_start();

// Protect page (login required)
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include("includes/header.php");
?>

<div class="container">

    <!-- Welcome Section -->
    <div class="card">
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>
        <p>Select a role to start your interview practice</p>
    </div>

    <h2 style="margin-top:20px;">Select Interview Role</h2>

    <div class="grid">

        <div class="card role-card">
            <h3>Frontend Developer</h3>
            <p>HTML, CSS, JavaScript</p>
            <a href="interview.php?role=frontend">
                <button class="btn">Start Interview</button>
            </a>
        </div>

        <div class="card role-card">
            <h3>Backend Developer</h3>
            <p>PHP, MySQL, APIs</p>
            <a href="interview.php?role=backend">
                <button class="btn">Start Interview</button>
            </a>
        </div>

        <div class="card role-card">
            <h3>HR Interview</h3>
            <p>Communication & Personality</p>
            <a href="interview.php?role=hr">
                <button class="btn">Start Interview</button>
            </a>
        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>