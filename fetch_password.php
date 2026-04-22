<?php
include 'config.php';

if (isset($_GET['staff_id'])) {
    $staff_id = $_GET['staff_id'];

    $stmt = $link->prepare("SELECT password FROM hospital_staff WHERE id = ? AND role = 'Receptionist'");
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $stmt->bind_result($password);
    $stmt->fetch();
    $stmt->close();

    echo $password ? $password : "****";
}
?>
