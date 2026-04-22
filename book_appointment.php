<?php
session_start();
include 'config.php';

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ensure only POST requests are allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit();
}

// Extract and validate input values
$doctor_id = isset($_POST['doctor_id']) ? (int) $_POST['doctor_id'] : null;
$patient_id = isset($_POST['patient_id']) ? (int) $_POST['patient_id'] : null;
$schedule_date = isset($_POST['date']) ? trim($_POST['date']) : null;
$time = isset($_POST['time']) ? trim($_POST['time']) : null;

if (!$doctor_id || !$patient_id || !$schedule_date || !$time) {
    echo json_encode(["success" => false, "message" => "Missing required fields"]);
    exit();
}

// Check if the selected slot is available and fetch bookings_per_slot
$checkSlotQuery = "SELECT bookings_per_slot FROM doctor_schedule 
                   WHERE doctor_id = ? AND schedule_date = ? AND start_time = ? AND is_available = 1 AND is_active = 1";
$stmt = $link->prepare($checkSlotQuery);
$stmt->bind_param("iss", $doctor_id, $schedule_date, $time);
$stmt->execute();
$stmt->bind_result($bookings_per_slot);
$stmt->fetch();
$stmt->close();

if ($bookings_per_slot === null) {
    echo json_encode(["success" => false, "message" => "Selected time slot is not available."]);
    exit();
}

// Get the current number of confirmed bookings for the slot
$appointmentCountQuery = "SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ?";
$stmt = $link->prepare($appointmentCountQuery);
$stmt->bind_param("iss", $doctor_id, $schedule_date, $time);
$stmt->execute();
$stmt->bind_result($current_bookings);
$stmt->fetch();
$stmt->close();

// Check if the number of bookings has already reached the limit
if ($current_bookings >= $bookings_per_slot) {
    echo json_encode(["success" => false, "message" => "This time slot is fully booked. Please select another slot."]);
    exit();
}

// Prevent a patient from booking the same doctor & time slot multiple times
$checkDuplicateQuery = "SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND patient_id = ? AND appointment_date = ? AND appointment_time = ?";
$stmt = $link->prepare($checkDuplicateQuery);
$stmt->bind_param("iiss", $doctor_id, $patient_id, $schedule_date, $time);
$stmt->execute();
$stmt->bind_result($existingBooking);
$stmt->fetch();
$stmt->close();

if ($existingBooking > 0) {
    echo json_encode(["success" => false, "message" => "You have already booked an appointment for this time slot."]);
    exit();
}

// Ensure total bookings do not exceed the allowed limit
if ($current_bookings + 1 > $bookings_per_slot) {
    echo json_encode(["success" => false, "message" => "Booking limit exceeded. Please choose another time slot."]);
    exit();
}

// Insert appointment if all conditions are met
$insertQuery = "INSERT INTO appointments (doctor_id, patient_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, 'confirmed')";
$stmt = $link->prepare($insertQuery);
$stmt->bind_param("iiss", $doctor_id, $patient_id, $schedule_date, $time);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Appointment booked successfully!"]);
} else {
    error_log("Error booking appointment: " . $stmt->error);
    echo json_encode(["success" => false, "message" => "Failed to book appointment."]);
}

$stmt->close();
$link->close();
?>
