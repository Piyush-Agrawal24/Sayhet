<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staff_id = $_POST['staff_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $role = $_POST['role'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    
    // If "Other" role is selected, get the new role name and update ENUM column
    if ($role === "Other" && !empty($_POST['new_role'])) {
        $new_role = $_POST['new_role'];

        // Fetch existing ENUM values
        $enum_query = "SHOW COLUMNS FROM hospital_staff LIKE 'role'";
        $result = $link->query($enum_query);
        $row = $result->fetch_assoc();
        preg_match("/^enum\((.*)\)$/", $row['Type'], $matches);
        $existing_roles = str_getcsv($matches[1], ",", "'");

        // Check if the new role already exists
        if (!in_array($new_role, $existing_roles)) {
            // Append new role to ENUM list
            $updated_roles = implode("','", array_merge($existing_roles, [$new_role]));
            $alter_enum_query = "ALTER TABLE hospital_staff MODIFY COLUMN role ENUM('$updated_roles')";
            $link->query($alter_enum_query);
        }

        $role = $new_role; // Assign new role to be stored
    }

    if ($role === "Receptionist" && !empty($_POST['password']) && isset($_POST['password']) && $_POST['password'] !== "****") {
        $password = $_POST['password'];
        $stmt = $link->prepare("UPDATE hospital_staff SET first_name = ?, last_name = ?, role = ?, email = ?, phone = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $first_name, $last_name, $role, $email, $phone, $password, $staff_id);
    } else {
        $stmt = $link->prepare("UPDATE hospital_staff SET first_name = ?, last_name = ?, role = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $first_name, $last_name, $role, $email, $phone, $staff_id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Staff updated successfully!'); window.location.href='hospital_create_staff.php';</script>";
    } else {
        echo "<script>alert('Error updating staff.');</script>";
    }
}
?>
