<?php
session_start();
include 'config.php';

if (!isset($_SESSION['email'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

if (isset($_POST['id'])) {
    $documentId = $_POST['id'];

    // Get file path
    $stmt = $link->prepare("SELECT file_path FROM user_records WHERE id = ?");
    $stmt->bind_param("i", $documentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $filePath = $row['file_path'];

        // Delete file from server
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete record from database
        $stmt = $link->prepare("DELETE FROM user_records WHERE id = ?");
        $stmt->bind_param("i", $documentId);
        $stmt->execute();

        echo json_encode(["status" => "success", "message" => "Document deleted successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Document not found"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
