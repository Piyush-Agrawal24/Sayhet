<?php
$host = "localhost"; // Change if your database is hosted elsewhere
$username = "u117244842_user";
$password = "user1@Sayhet";
$database = "u117244842_sayhet";

// Create connection
$link = new mysqli($host, $username, $password, $database);

// Check connection
if ($link->connect_error) {
    die("Connection failed: " . $link->connect_error);  // Connection failed
} 
?>
