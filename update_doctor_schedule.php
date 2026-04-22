<?php
session_start();
include 'config.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = $_POST['doctor_id'];
    $days = $_POST['day'];
    $available = $_POST['available'] ?? [];
    $start_times = $_POST['start_time'];
    $end_times = $_POST['end_time'];

    $lunch_duration = $_POST['lunch_duration'];
    $lunch_time = $_POST['lunch_time'];
    $enable_lunch = isset($_POST['enable_lunch']) ? 1 : 0;

    foreach ($days as $day) {
        $start_time = $start_times[$day];
        $end_time = $end_times[$day];
        $is_available = isset($available[$day]) ? 1 : 0;

        // Check if schedule exists
        $checkQuery = "SELECT id FROM doctor_schedule WHERE doctor_id = ? AND day_of_week = ?";
        $stmt = $link->prepare($checkQuery);
        $stmt->bind_param("is", $doctor_id, $day);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Update existing schedule
            $updateQuery = "UPDATE doctor_schedule 
                            SET start_time = ?, end_time = ?, is_available = ?, 
                                lunch_time = ?, lunch_duration = ?, lunch_enabled = ?
                            WHERE doctor_id = ? AND day_of_week = ?";
            $stmt = $link->prepare($updateQuery);
            $stmt->bind_param("ssississ", $start_time, $end_time, $is_available, 
                              $lunch_time, $lunch_duration, $enable_lunch, $doctor_id, $day);
        } else {
            // Insert new schedule
            $insertQuery = "INSERT INTO doctor_schedule (doctor_id, day_of_week, start_time, end_time, 
                                                         is_available, lunch_time, lunch_duration, lunch_enabled) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $link->prepare($insertQuery);
            $stmt->bind_param("ississis", $doctor_id, $day, $start_time, $end_time, $is_available, 
                              $lunch_time, $lunch_duration, $enable_lunch);
        }

        if (!$stmt->execute()) {
            echo json_encode(["success" => false, "error" => $stmt->error]);
            exit();
        }
    }

    echo json_encode(["success" => true]);
    exit();
} else {
    echo json_encode(["success" => false, "error" => "Invalid request"]);
}
?>
