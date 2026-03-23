<?php

$hostname = "localhost";
$user = "root";
$pass = "";
$db = "kolokvijumi";

$conn = new mysqli($hostname,$user,$pass,$db);

if($conn->connect_error){
    echo ("Error connecting to db: $conn->connect_errno");
}

?>