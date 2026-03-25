<?php
session_start();
session_destroy();

// Correct path
header("Location: /ai-interview/login.php");
exit();
?>