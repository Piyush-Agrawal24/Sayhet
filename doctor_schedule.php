<?php 
session_start();
include "config.php"; // Ensure $link is defined

// Ensure the doctor is logged in
if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['doctor_remember_me_token'])) {
        $token = $_COOKIE['doctor_remember_me_token'];
        $sql = "SELECT email FROM doctors WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $doctor = $result->fetch_assoc();
            $_SESSION['email'] = $doctor['email'];
        } else {
            header("Location: doctor_login.php");
            exit();
        }
    } else {
        header("Location: doctor_login.php");
        exit();
    }
}

$doctor_email = $_SESSION['email'];

// Fetch doctor ID
$doctorQuery = "SELECT id FROM doctors WHERE email = ?";
$doctorStmt = $link->prepare($doctorQuery);
$doctorStmt->bind_param("s", $doctor_email);
$doctorStmt->execute();
$doctorStmt->store_result();

if ($doctorStmt->num_rows === 0) {
    die("Error: Doctor not found.");
}

$doctorStmt->bind_result($doctor_id);
$doctorStmt->fetch();
$doctorStmt->close();


$existingSchedule = [];
$scheduleQuery = "SELECT day_of_week, start_time FROM doctor_schedule WHERE doctor_id = ?";
$scheduleStmt = $link->prepare($scheduleQuery);
$scheduleStmt->bind_param("i", $doctor_id);
$scheduleStmt->execute();
$result = $scheduleStmt->get_result();

while ($row = $result->fetch_assoc()) {
    $dayIndex = $row['day_of_week'];
    $existingSchedule[$dayIndex][] = $row['start_time'];
}

$scheduleStmt->close();


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bookings_per_slot = $_POST["bookings_per_slot"];
    $days = $_POST["days"] ?? [];
    $slots = $_POST["slots"] ?? [];

    $link->begin_transaction();
    try {
        $insertQuery = "INSERT INTO doctor_schedule 
                        (doctor_id, day_of_week, schedule_date, start_time, end_time, is_available, is_active, bookings_per_slot) 
                        VALUES (?, ?, ?, ?, ?, 1, ?, ?)";
        $stmt = $link->prepare($insertQuery);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $link->error);
        }

        foreach ($days as $day) {
            $dayIndex = ["Sunday" => 0, "Monday" => 1, "Tuesday" => 2, "Wednesday" => 3, 
                         "Thursday" => 4, "Friday" => 5, "Saturday" => 6][$day];

            $today = date("Y-m-d");
            $currentWeekday = date("w");
            $daysUntilNext = ($dayIndex >= $currentWeekday) ? ($dayIndex - $currentWeekday) : (7 - ($currentWeekday - $dayIndex));
            $schedule_date = date("Y-m-d", strtotime("+$daysUntilNext days", strtotime($today)));

            foreach ($slots[$day] as $time) {
                $start_time = $time;
                $end_time = date("H:i:s", strtotime("$time +1 hour"));

                // Check if the slot already exists
                $checkQuery = "SELECT id FROM doctor_schedule WHERE doctor_id = ? AND schedule_date = ? AND start_time = ? AND end_time = ?";
                $checkStmt = $link->prepare($checkQuery);
                $checkStmt->bind_param("isss", $doctor_id, $schedule_date, $start_time, $end_time);
                $checkStmt->execute();
                $checkStmt->store_result();

                if ($checkStmt->num_rows == 0) { // Insert only if slot doesn't exist
                    $stmt->bind_param("iisssii", $doctor_id, $dayIndex, $schedule_date, $start_time, $end_time, $is_active, $bookings_per_slot);
                    $stmt->execute();
                }

                $checkStmt->close();
            }
        }

        $link->commit();
        echo "Schedule updated successfully.";
    } catch (Exception $e) {
        $link->rollback();
        die("Transaction failed: " . $e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Schedule</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Doctor Work Schedule</h2>
        
        <form id="scheduleForm" enctype="multipart/form-data" method="POST" action="doctor_schedule.php">
            <label>Number of Patients Per Slot:</label>
            <input type="number" name="bookings_per_slot" min="1" max="10" value="5">

            <table>
                <tr>
                    <th>Day</th>
                    <th>Date</th>
                    <th>Work?</th>
                    <th>Time Slots</th>
                </tr>
                <?php 
                $days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
                $today = date("Y-m-d");
                $currentWeekday = date("w");

                foreach ($days as $day):
                    $dayIndex = ["Sunday" => 0, "Monday" => 1, "Tuesday" => 2, "Wednesday" => 3, 
                                "Thursday" => 4, "Friday" => 5, "Saturday" => 6][$day];

                    $daysUntilNext = ($dayIndex >= $currentWeekday) ? ($dayIndex - $currentWeekday) : (7 - ($currentWeekday - $dayIndex));
                    $schedule_date = date("Y-m-d", strtotime("+$daysUntilNext days", strtotime($today)));
                ?>
                    <tr>
                        <td><?= $day ?></td>
                        <td><?= $schedule_date ?></td>
                        <td><input type="checkbox" name="days[]" value="<?= $day ?>" <?= isset($existingSchedule[$dayIndex]) ? 'checked' : '' ?>></td>
                        <td>
                            <?php for ($h = 0; $h < 24; $h++): 
                                $timeSlot = str_pad($h, 2, "0", STR_PAD_LEFT) . ":00:00";
                                $checked = (isset($existingSchedule[$dayIndex]) && in_array($timeSlot, $existingSchedule[$dayIndex])) ? 'checked' : '';
                            ?>
                                <input type="checkbox" name="slots[<?= $day ?>][]" value="<?= $timeSlot ?>" <?= $checked ?>> 
                                <?= str_pad($h, 2, "0", STR_PAD_LEFT) ?>:00 - <?= str_pad($h+1, 2, "0", STR_PAD_LEFT) ?>:00
                            <?php endfor; ?>
                        </td>

                    </tr>
                <?php endforeach; ?>
            </table>

            <button type="submit">Save Schedule</button>
        </form>
    </div>

    <script>
        document.getElementById("scheduleForm").addEventListener("submit", function(e) {
            e.preventDefault();
            let formData = new FormData(this);
        
            fetch("doctor_schedule", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                window.location.href = "doctor_view_schedule.php";  // Redirect after saving
            })
            .catch(error => console.error("Error:", error));
        });
    </script>
</body>
</html>
