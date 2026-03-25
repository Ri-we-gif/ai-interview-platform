<?php
session_start();
include("includes/db.php");
include("api/ai_evaluate.php");

$answer = $_POST['answer'];
$role = $_GET['role'];

// Store answer
$_SESSION['answers'][] = $answer;

// Move to next question
$_SESSION['current_q']++;

if($_SESSION['current_q'] < 3){
    header("Location: interview.php?role=$role");
    exit();
}

// ✅ When all 3 questions completed
$answers = $_SESSION['answers'];
$user_id = $_SESSION['user_id'];

// Simple scoring logic
$score = 0;
$feedback = "";

foreach($answers as $i => $ans){
    $question = $_SESSION['questions'][$i]['question'];

    $aiResponse = getAIFeedback($question, $ans);

    mysqli_query($conn, "INSERT INTO results (user_id, question, answer, score, feedback) 
    VALUES ('$user_id', '$question', '$ans', '$score', '$aiResponse')");
}

// Save to database
foreach($answers as $i => $ans){
    $question = $_SESSION['questions'][$i]['question'];

    mysqli_query($conn, "INSERT INTO results (user_id, question, answer, score, feedback) 
    VALUES ('$user_id', '$question', '$ans', '$score', '$feedback')");
}

// Store for result page
$_SESSION['final_score'] = $score;
$_SESSION['final_feedback'] = $feedback;

// Redirect to result
header("Location: result.php");
exit();
?>