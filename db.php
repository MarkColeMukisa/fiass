<?php 
// DB Variables
$servername = "localhost";
$user  = "root";
$password = "";
$db = "fiass_db";

//Connection String
$conn = new mysqli($servername,$user,$password,$db);

if($conn->connect_error){
    die("Connection Failed! " . $conn->connect_error);
}

?>