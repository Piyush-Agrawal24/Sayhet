<?php
session_start();
if (!isset($_GET['user_id'])) {
    die("No patient selected.");
}

$_SESSION['user_id'] = $_GET['user_id'];

// Redirect to doctor_create_report.php
header("Location: doctor_create_report.php");
exit();
?>
