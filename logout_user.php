<?php
session_start();
include 'config.php'; // Ensure this file connects to your database

// Check if the user is logged in
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    
    // Remove remember token from database
    $query = "UPDATE users SET remember_me_token = NULL WHERE email = ?";
    $stmt = $link->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
}

// Destroy session
session_unset();
session_destroy();

// Delete the remember token cookie
setcookie("remember_me_token", "", time() - 3600, "/");

// Ensure no output before redirect
ob_start();
header("Location: patient_login.php");
ob_end_flush();
exit;
?>
