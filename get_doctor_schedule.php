<?php 
include 'config.php';

header('Content-Type: application/json');

if (!isset($link) || !$link) {
    die(json_encode(["error" => "Database connection failed"]));
}

$doctorId = filter_input(INPUT_GET, 'doctor_id', FILTER_VALIDATE_INT);
$date = filter_input(INPUT_GET, 'date', FILTER_SANITIZE_STRING);

if (!$doctorId || !$date) {
    echo json_encode(["error" => "Invalid doctor ID or date"]);
    exit();
}

// Fetch doctor schedule for the given date
$sql = "SELECT start_time, end_time, bookings_per_slot, is_available FROM doctor_schedule WHERE doctor_id = ? AND schedule_date = ? AND is_active = 1";

$stmt = $link->prepare($sql);

if (!$stmt) {
    die(json_encode(["error" => "Query preparation failed: " . $link->error]));
}

$stmt->bind_param("is", $doctorId, $date);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die(json_encode(["error" => "No schedule available for this date - Check doctor_id: $doctorId, date: $date"]));
}


$schedule = $result->fetch_assoc();

$startTime = strtotime($schedule['start_time']);
$endTime = strtotime($schedule['end_time']);
$bookingsPerSlot = intval($schedule['bookings_per_slot']);
$isAvailable = ($schedule['is_available'] == 1);

if (!$startTime || !$endTime) {
    echo json_encode(["error" => "Invalid time format in database"]);
    exit();
}

if (!$isAvailable) {
    echo json_encode(["error" => "Doctor is unavailable on this date"]);
    exit();
}

// Fetch current bookings for this doctor on this date
$bookingsSql = "SELECT appointment_time, COUNT(*) as booked_count FROM appointments WHERE doctor_id = ? AND appointment_date = ? GROUP BY appointment_time";
$bookingsStmt = $link->prepare($bookingsSql);

if (!$bookingsStmt) {
    die(json_encode(["error" => "Booking query preparation failed: " . $link->error]));
}

$bookingsStmt->bind_param("is", $doctorId, $date);
$bookingsStmt->execute();
$bookingsResult = $bookingsStmt->get_result();

// Store booked slots count
$bookedSlots = [];
while ($row = $bookingsResult->fetch_assoc()) {
    $bookedSlots[$row['appointment_time']] = $row['booked_count'];
}

$slots = [];
$slotDuration = 60 * 60; // 1 hour in seconds

while ($startTime < $endTime) {
    $endSlot = $startTime + $slotDuration;
    if ($endSlot > $endTime) break;

    $slotTime = date("H:i", $startTime);
    $formattedSlot = date("h:i A", $startTime) . " - " . date("h:i A", $endSlot);

    // Check how many bookings exist for this slot
    $currentBookings = $bookedSlots[$slotTime] ?? 0;

    // Slot is available only if current bookings < max bookings allowed
    $availableSpots = $bookingsPerSlot - $currentBookings;

    if ($availableSpots > 0) {
        $slots[] = [
            "time" => $slotTime,
            "formatted" => $formattedSlot,
            "bookings_per_slot" => $bookingsPerSlot,
            "available_spots" => $availableSpots
        ];
    }

    $startTime = $endSlot;
}

echo json_encode($slots);
?>
