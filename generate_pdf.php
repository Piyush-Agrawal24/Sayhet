<?php
require('fpdf/fpdf.php');
include 'config.php';

session_start();
$doctor_id = $_GET['doctor_id'] ?? null;

$user_id = $_GET['user_id'] ?? null;


// Fetch doctor details
$doctor_stmt = $link->prepare("SELECT * FROM doctors WHERE id = ?");
$doctor_stmt->bind_param("i", $doctor_id);
$doctor_stmt->execute();
$doctor = $doctor_stmt->get_result()->fetch_assoc();

if (!$doctor) {
    die("Doctor not found.");
}
$doctor_name = "Dr. " . $doctor['first_name'] . " " . $doctor['last_name'];

// Fetch patient details
$patient_stmt = $link->prepare("SELECT * FROM users WHERE id = ?");
$patient_stmt->bind_param("i", $user_id);
$patient_stmt->execute();
$patient = $patient_stmt->get_result()->fetch_assoc();

if (!$patient) {
    die("Patient not found.");
}

// Fetch hospital details
$hospital_stmt = $link->prepare("SELECT * FROM hospitals WHERE id = ?");
$hospital_stmt->bind_param("i", $doctor['hospital_id']);
$hospital_stmt->execute();
$hospital = $hospital_stmt->get_result()->fetch_assoc();
$hospital_name = $hospital['hospital_name'];

// Fetch latest prescription
$prescription_stmt = $link->prepare("
    SELECT * FROM user_records 
    WHERE user_id = ? AND doctor_name = ? AND document_type = 'Prescriptions' 
    ORDER BY uploaded_at DESC LIMIT 1
");
$prescription_stmt->bind_param("is", $user_id, $doctor_name);
$prescription_stmt->execute();
$prescription = $prescription_stmt->get_result()->fetch_assoc();

// Generate PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(190, 10, $hospital['hospital_name'], 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(190, 6, $hospital['location'] . ", " . $hospital['city'], 0, 1, 'C');
$pdf->Cell(190, 6, "Phone: " . $hospital['phone'], 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(95, 6, "Dr. " . $doctor['first_name'] . " " . $doctor['last_name'], 0, 0, 'L');
$pdf->Cell(95, 6, "Patient: " . $patient['first_name'] . " " . $patient['last_name'], 0, 1, 'R');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(95, 6, $doctor['degree'] . " | " . $doctor['speciality'], 0, 0, 'L');
$pdf->Cell(95, 6, "ID: " . $patient['id'] . " | DoB: " . $patient['dob'], 0, 1, 'R');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 6, "Prescription", 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(190, 6, "Complaints: " . implode(", ", json_decode($prescription['complaints'] ?? '[]')), 0, 'L');
$pdf->MultiCell(190, 6, "Diagnosis: " . implode(", ", json_decode($prescription['diagnosis'] ?? '[]')), 0, 'L');
$pdf->MultiCell(190, 6, "Medicines: " . implode(", ", json_decode($prescription['medicines'] ?? '[]')), 0, 'L');
$pdf->MultiCell(190, 6, "Advice: " . $prescription['advice'], 0, 'L');
$pdf->MultiCell(190, 6, "Tests: " . implode(", ", json_decode($prescription['tests'] ?? '[]')), 0, 'L');
$pdf->Ln(10);

// Save PDF
$pdf_dir = "uploads/prescriptions/";
if (!is_dir($pdf_dir)) {
    mkdir($pdf_dir, 0777, true); // Create the directory if it doesn't exist
}

$pdf_path = $pdf_dir . "prescription_{$user_id}_" . time() . ".pdf";
$pdf->Output($pdf_path, "F");


// Check if prescription record exists, then update or insert
if ($prescription) {
    // Update file_path in the existing record
    $update_stmt = $link->prepare("UPDATE user_records SET file_path = ? WHERE id = ?");
    $update_stmt->bind_param("si", $pdf_path, $prescription['id']);
    $update_stmt->execute();
} else {
    // Insert new record if no prescription exists
    $insert_stmt = $link->prepare("
        INSERT INTO user_records (user_id, document_type, file_path, uploaded_at, doctor_name, hospital_name) 
        VALUES (?, 'Prescriptions', ?, NOW(), ?, ?)
    ");
    $insert_stmt->bind_param("isss", $user_id, $pdf_path, $doctor_name, $hospital_name);
    $insert_stmt->execute();
}

// Redirect to PDF file
echo "<script>alert('Prescription PDF generated!'); window.location.href='$pdf_path';</script>";
?>
