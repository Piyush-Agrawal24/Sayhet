<?php
require "config.php"; // Ensure database connection

// Debugging: Log request method
error_log("Request method: " . $_SERVER["REQUEST_METHOD"]);

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request method. Please use POST.");
}

// Debugging: Check if input data exists
if (!isset($_POST["appointment_id"], $_POST["user_id"])) {
    die("Missing required parameters.");
}

$appointment_id = intval($_POST["appointment_id"]);
$user_id = intval($_POST["user_id"]);

// Debugging: Log received data
error_log("Received Appointment ID: $appointment_id");
error_log("Received User ID: $user_id");

// Prepare SQL query
$sql = "DELETE FROM appointments WHERE id = ? AND user_id = ?";
$stmt = $link->prepare($sql);

if (!$stmt) {
    die("Database error: " . $link->error);
}

$stmt->bind_param("ii", $appointment_id, $user_id);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "Error deleting appointment: " . $stmt->error;
}

$stmt->close();
?>
