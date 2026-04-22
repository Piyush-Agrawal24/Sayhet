<?php
include 'config.php'; // Include database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['pdf'])) {
    $user_id = $_POST['user_id'] ?? null;
    $document_type = $_POST['document_type'] ?? '';
    $doctor_name = $_POST['doctor_name'] ?? '';
    $hospital_name = $_POST['hospital_name'] ?? '';

    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Generate a unique file name
    $file_name = time() . '_' . basename($_FILES['pdf']['name']);
    $file_path = $upload_dir . $file_name;

    if (move_uploaded_file($_FILES['pdf']['tmp_name'], $file_path)) {
        // Insert file data into the database
        $stmt = $link->prepare("INSERT INTO user_records (user_id, document_type, file_path, doctor_name, hospital_name) VALUES (?, ?, ?, ?, ?)");
        if ($stmt === false) {
            error_log("MySQL Prepare Error: " . $link->error);
            echo "Database error.";
            exit;
        }

        $stmt->bind_param("issss", $user_id, $document_type, $file_path, $doctor_name, $hospital_name);
        if ($stmt->execute()) {
            echo "PDF uploaded and saved in database.";
        } else {
            error_log("MySQL Execute Error: " . $stmt->error);
            echo "Error saving to database.";
        }
        $stmt->close();
    } else {
        echo "File upload failed.";
    }
} else {
    echo "No file uploaded.";
}
?>
