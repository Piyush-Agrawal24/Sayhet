<?php
session_start();
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $link->prepare("DELETE FROM hospital_staff WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: hospital_create_staff.php?success=Staff deleted successfully");
    } else {
        echo "Error deleting staff.";
    }
}
?>
