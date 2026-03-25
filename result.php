<?php
session_start();
include("includes/header.php");

$score = $_SESSION['final_score'];
$feedback = $_SESSION['final_feedback'];
$answers = $_SESSION['answers'];
?>

<div class="container">
    <div class="card">
        <h2>Interview Completed 🎉</h2>

        <p class="score">Score: <?php echo $score; ?>/9</p>

        <h3>AI Feedback:</h3>
        <p><?php echo $feedback; ?></p>

        <h3>Your Answers:</h3>
        <ul>
            <?php foreach($answers as $a){ ?>
                <li><?php echo $a; ?></li>
            <?php } ?>
        </ul>

        <br>
        <a href="dashboard.php">
            <button class="btn">Back to Dashboard</button>
        </a>
    </div>
</div>

<?php
// Clear session for next attempt
unset($_SESSION['questions']);
unset($_SESSION['answers']);
unset($_SESSION['current_q']);
unset($_SESSION['final_score']);
unset($_SESSION['final_feedback']);

include("includes/footer.php");
?>