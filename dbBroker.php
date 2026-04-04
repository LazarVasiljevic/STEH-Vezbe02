<?php

<<<<<<< HEAD
$host = "db";
$user = "student";
$pass = "student";
$db = "kolokvijumi";


$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo ("error connecting to database: $conn->connect_errno");
}
=======
$hostname = "localhost";
$user = "root";
$pass = "";
$db = "kolokvijumi";

$conn = new mysqli($hostname,$user,$pass,$db);

if($conn->connect_error){
    echo ("Error connecting to db: $conn->connect_errno");
}

?>
>>>>>>> 9a283cbed4118132365c8209a8d0167f4af3d77f
