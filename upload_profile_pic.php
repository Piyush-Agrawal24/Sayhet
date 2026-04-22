<?php
session_start();
include "config.php"; // Use config.php for database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['user_id']) && !empty($_POST['user_id'])) {
        $Id = htmlspecialchars($_POST['user_id']);
    } else {
        die(json_encode(["success" => false, "message" => "User ID missing!"]));
    }

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
        $uploadDir = 'profile/'; // Use "profile/" folder
        $fileTmp = $_FILES['profile_pic']['tmp_name'];
        $fileExt = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $newFileName = "profile_" . time() . "." . $fileExt;
        $filePath = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmp, $filePath)) {
            // Update profile picture in the database using user ID
            $updateQuery = "UPDATE users SET profile_picture = '$filePath' WHERE id = '$Id'";
            if (mysqli_query($link, $updateQuery)) {
                header("Location: patient_account_info.php"); // Redirect after successful update
                exit();
            } else {
                echo json_encode(["success" => false, "message" => "Database update failed"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "File upload failed"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "No file uploaded or file error: " . $_FILES['profile_pic']['error']]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}
?>
