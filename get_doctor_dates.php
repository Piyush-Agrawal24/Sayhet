<?php
include 'config.php';

$doctor_id = $_GET['doctor_id'] ?? 0;
if (!$doctor_id) {
    echo json_encode([]);
    exit();
}

$sql = "SELECT DISTINCT schedule_date FROM doctor_schedule WHERE doctor_id = ? AND is_available = 1 AND is_active = 1 AND schedule_date >= CURDATE() ORDER BY schedule_date ASC";
$stmt = $link->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

$dates = [];
while ($row = $result->fetch_assoc()) {
    $dates[] = ['date' => $row['schedule_date']];
}

header('Content-Type: application/json');
echo json_encode($dates, JSON_PRETTY_PRINT);
?>
