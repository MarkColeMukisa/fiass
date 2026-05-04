<?php 
require_once 'db.php';

//SQL to select/ fetch from the db
$sql = "SELECT * FROM inquiries";

$result = mysqli_query($conn,$sql);

//Data is stored in an array
$inquiries = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>