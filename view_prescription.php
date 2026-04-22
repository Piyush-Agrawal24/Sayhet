<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('fpdf/fpdf.php'); // Check if error occurs here
include 'config.php';

session_start();

if (!isset($_GET['user_id']) || !isset($_GET['doctor_id'])) {
    die("Unauthorized access.");
}

$user_id = $_GET['user_id'];
$doctor_id = $_GET['doctor_id'];

// Fetch doctor details
$doctor_stmt = $link->prepare("SELECT * FROM doctors WHERE id = ?");
$doctor_stmt->bind_param("i", $doctor_id);
$doctor_stmt->execute();
$doctor = $doctor_stmt->get_result()->fetch_assoc();
$doctor_name = "Dr. " . $doctor['first_name'] . " " . $doctor['last_name'];

// Fetch patient details
$patient_stmt = $link->prepare("SELECT * FROM users WHERE id = ?");
$patient_stmt->bind_param("i", $user_id);
$patient_stmt->execute();
$patient = $patient_stmt->get_result()->fetch_assoc();

// Fetch hospital details
$hospital_stmt = $link->prepare("SELECT * FROM hospitals WHERE id = ?");
$hospital_stmt->bind_param("i", $doctor['hospital_id']);
$hospital_stmt->execute();
$hospital = $hospital_stmt->get_result()->fetch_assoc();
$hospital_name = $hospital['hospital_name'];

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

// Save PDF
$pdf_dir = "uploads/prescriptions/";
if (!is_dir($pdf_dir)) {
    mkdir($pdf_dir, 0777, true); // Create the directory if it doesn't exist
}

$pdf_path = $pdf_dir . "prescription_{$user_id}_" . time() . ".pdf";
$pdf->Output($pdf_path, "F");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Prescription PDF</title>
</head>
<body>
    <iframe src="<?php echo $pdf_path; ?>" width="100%" height="600px"></iframe>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?php echo $pdf_path; ?>" download>
            <button>Download</button>
        </a>
        <form action="save_prescription.php" method="post">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
            <input type="hidden" name="doctor_id" value="<?php echo $doctor_id; ?>">
            <input type="hidden" name="pdf_path" value="<?php echo $pdf_path; ?>">
            <button type="submit">Share</button>
        </form>
    </div>
</body>
</html>
