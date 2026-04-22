<?php
require "config.php"; // Ensure database connection

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request method. Please use POST.");
}

// Ensure required parameters exist
if (!isset($_POST["appointment_id"], $_POST["user_id"])) {
    die("Missing required parameters.");
}

$appointment_id = intval($_POST["appointment_id"]); // Convert to integer
$user_id = intval($_POST["user_id"]); // Convert to integer

// Debugging logs (check error_log for these messages)
error_log("Deleting appointment ID: $appointment_id for User ID: $user_id");

// Prepare SQL statement
$sql = "DELETE FROM appointments WHERE id = ? AND user_id = ?";
$stmt = $link->prepare($sql);

if ($stmt === false) {
    die("Error preparing statement: " . $link->error);
}

$stmt->bind_param("ii", $appointment_id, $user_id);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "Error executing query: " . $stmt->error;
}

$stmt->close();
?>
