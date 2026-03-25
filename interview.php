<?php
session_start();
include("includes/db.php");
include("includes/header.php");

$role = $_GET['role'];

// Reset session if role changes
if(!isset($_SESSION['role']) || $_SESSION['role'] != $role){
    $_SESSION['role'] = $role;
    unset($_SESSION['questions']);
    unset($_SESSION['answers']);
    unset($_SESSION['current_q']);
}

// Initialize session for questions
if(!isset($_SESSION['questions'])){
    $query = mysqli_query($conn, "SELECT * FROM questions WHERE role='$role' ORDER BY RAND() LIMIT 3");
    
    $_SESSION['questions'] = [];
    
    while($row = mysqli_fetch_assoc($query)){
        $_SESSION['questions'][] = $row;
    }

    $_SESSION['current_q'] = 0;
    $_SESSION['answers'] = [];
}

// Current question index
$index = $_SESSION['current_q'];
$question = $_SESSION['questions'][$index]['question'];
?>

<div class="container">
    <div class="card">
        <h3>Question <?php echo $index + 1; ?> of 3</h3>
        <p><?php echo $question; ?></p>

        <form action="process.php?role=<?php echo $role; ?>" method="POST" onsubmit="return validateAnswer()">
    
    <textarea id="answerBox" name="answer" placeholder="Type or speak your answer..."></textarea>

    <button type="button" onclick="startVoice()" class="btn">🎤 Start</button>
    <button type="button" onclick="stopVoice()" class="btn">🛑 Stop</button>

    <button class="btn">Next</button>
</form>
    </div>
</div>

<?php include("includes/footer.php"); ?>