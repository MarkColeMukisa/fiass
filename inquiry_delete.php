<?php 
session_start();

require_once 'db.php';

// Check if id is set via POST
if(isset($_POST['id'])) {
    $id = intval($_POST['id']);

    //SQL to delete
    $sql = "DELETE FROM inquiries WHERE ID = $id";

    if($conn->query($sql) === TRUE) {
        $_SESSION['success'] = "Inquiry deleted successfully!.";
    }else{
        $_SESSION['error'] = "Failed to delete Inquiry.";
    }
} else {
    $_SESSION['error'] = "No inquiry ID provided for deletion.";
}

// Redirect after Deletion to the status message anchor
header("Location: dashboard.php#status-message");
exit();

$conn->close();
?>