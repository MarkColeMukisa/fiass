<?php 
session_start();

require_once 'db.php';

// Form Data variables
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

// SQL to insert data into the db
$sql = "INSERT INTO inquiries(fullname,email,subject,message) VALUES('$fullname', '$email', '$subject', '$message')";

if($conn->query($sql)){
    $_SESSION['success'] = "Inquiry captured successfully!.";
}else{
    $_SESSION['error'] = "Failed to capture the inquiry!.";
}

header("Location: contact.php#contact-form");
exit();
?>