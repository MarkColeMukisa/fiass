<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $sql = "INSERT INTO users (fullname, email, password, role) VALUES ('$fullname', '$email', '$password', '$role')";

    if ($conn->query($sql)) {
        $_SESSION['success'] = "Registration successful! Please login.";
    } else {
        $_SESSION['error'] = "Registration failed: " . $conn->error;
    }
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>
