<?php
include 'config.php';
header('Content-Type: application/json');

if (!isset($_POST['hospital_id']) && isset($_SESSION['hospital_id'])) {
    $_POST['hospital_id'] = $_SESSION['hospital_id'];
}

if (!isset($_POST['hospital_id'])) {
    echo json_encode(['error' => 'Hospital ID not provided.']);
    exit();
}

$hospital_id = $_POST['hospital_id'];
$doctor_id = isset($_POST['doctor_id']) ? $_POST['doctor_id'] : 'All';
$current_date = date('Y-m-d'); // Get today's date

if ($doctor_id === 'All') {
    $sql = "SELECT appointments.*, doctors.first_name AS doctor_name, 
                   doctors.specialty, users.first_name AS patient_name 
            FROM appointments 
            JOIN doctors ON appointments.doctor_id = doctors.id 
            JOIN users ON appointments.user_id = users.id 
            WHERE doctors.hospital_id = ? AND appointments.appointment_date >= ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("is", $hospital_id, $current_date);
} else {
    $sql = "SELECT appointments.*, doctors.first_name AS doctor_name, 
                   users.first_name AS patient_name 
            FROM appointments 
            JOIN doctors ON appointments.doctor_id = doctors.id 
            JOIN users ON appointments.user_id = users.id 
            WHERE doctors.hospital_id = ? 
            AND appointments.doctor_id = ? 
            AND appointments.appointment_date >= ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iis", $hospital_id, $doctor_id, $current_date);
}

$stmt->execute();
$result = $stmt->get_result();

$appointments = [];
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

echo json_encode($appointments);
?>
