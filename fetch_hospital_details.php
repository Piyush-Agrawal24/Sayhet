<?php
include 'config.php'; // Database connection

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['hospital_name'])) {
    $hospital_name = trim($_POST['hospital_name']);

    $stmt = $link->prepare("SELECT id, city, location FROM hospitals WHERE hospital_name = ?");
    if ($stmt) {
        $stmt->bind_param("s", $hospital_name);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            echo json_encode(["success" => true, "hospital_id" => $row['id'], "city" => $row['city'], "location" => $row['location']]);
        } else {
            echo json_encode(["success" => false]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false]);
    }
}
$link->close();
?>
