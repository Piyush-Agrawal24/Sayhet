<?php
include 'config.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $doctor_id = $_POST['doctor_id'];
    $pdf_path = $_POST['pdf_path'];

    // Fetch doctor and hospital names
    $doctor_stmt = $link->prepare("SELECT first_name, last_name, hospital_id FROM doctors WHERE id = ?");
    $doctor_stmt->bind_param("i", $doctor_id);
    $doctor_stmt->execute();
    $doctor = $doctor_stmt->get_result()->fetch_assoc();
    $doctor_name = "Dr. " . $doctor['first_name'] . " " . $doctor['last_name'];

    $hospital_stmt = $link->prepare("SELECT hospital_name FROM hospitals WHERE id = ?");
    $hospital_stmt->bind_param("i", $doctor['hospital_id']);
    $hospital_stmt->execute();
    $hospital = $hospital_stmt->get_result()->fetch_assoc();
    $hospital_name = $hospital['hospital_name'];

    // Insert into user_records
    $insert_stmt = $link->prepare("INSERT INTO user_records (user_id, document_type, file_path, uploaded_at, doctor_name, hospital_name) VALUES (?, 'Prescriptions', ?, NOW(), ?, ?)");
    $insert_stmt->bind_param("isss", $user_id, $pdf_path, $doctor_name, $hospital_name);
    
    if ($insert_stmt->execute()) {
        echo "<script>alert('Prescription shared successfully!'); window.location.href='appointment_details.php';</script>";
    } else {
        echo "<script>alert('Error sharing prescription.');</script>";
    }
}
?>
