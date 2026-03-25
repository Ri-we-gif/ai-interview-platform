<?php

$conn = mysqli_connect("localhost", "root", "", "ai_interview","3308");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>