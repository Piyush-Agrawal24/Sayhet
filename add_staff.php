<?php
session_start();
include 'config.php';


// Ensure the hospital is logged in
if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['hospital_remember_me_token'])) {
        $token = $_COOKIE['hospital_remember_me_token'];
        $sql = "SELECT email FROM hospitals WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        if (!$stmt) {
            die("Error preparing statement: " . $link->error);
        }
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $hospital = $result->fetch_assoc();
            $_SESSION['email'] = $hospital['email'];
        } else {
            header("Location: hospital_login.php");
            exit();
        }
    } else {
        header("Location: hospital_login.php");
        exit();
    }
}

$hospital_email = $_SESSION['email'];

// Fetch hospital_id
$hospital_query = $link->prepare("SELECT id FROM hospitals WHERE email = ?");
$hospital_query->bind_param("s", $hospital_email);
$hospital_query->execute();
$hospital_query->bind_result($hospital_id);
$hospital_query->fetch();
$hospital_query->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $role = $_POST['role'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Handle "Other" role dynamically
    if ($role === "Other" && !empty($_POST['new_role'])) {
        $new_role = $_POST['new_role'];
        $enum_query = "SHOW COLUMNS FROM hospital_staff LIKE 'role'";
        $result = $link->query($enum_query);
        $row = $result->fetch_assoc();
        preg_match("/^enum\\((.*)\\)$/", $row['Type'], $matches);
        $existing_roles = str_getcsv($matches[1], ",", "'");
        if (!in_array($new_role, $existing_roles)) {
            $updated_roles = implode("','", array_merge($existing_roles, [$new_role]));
            $alter_enum_query = "ALTER TABLE hospital_staff MODIFY COLUMN role ENUM('$updated_roles')";
            $link->query($alter_enum_query);
        }
        $role = $new_role;
    }

    if ($role === "Receptionist" && !empty($_POST['password'])) {
        $password = $_POST['password'];
        $stmt = $link->prepare("INSERT INTO hospital_staff (hospital_id, first_name, last_name, role, email, phone, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $hospital_id, $first_name, $last_name, $role, $email, $phone, $password);
    } else {
        $stmt = $link->prepare("INSERT INTO hospital_staff (hospital_id, first_name, last_name, role, email, phone) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $hospital_id, $first_name, $last_name, $role, $email, $phone);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Staff added successfully!'); window.location.href='hospital_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error adding staff.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Hospital Staff</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 350px;
            text-align: center;
        }
        h2 { margin-bottom: 20px; }
        label { display: block; text-align: left; margin: 10px 0 5px; }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background-color: #218838; }
        #new_role_container, #password_container { display: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Hospital Staff</h2>
    <form method="POST">
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" required>

        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" required>

        <label for="role">Role:</label>
        <select id="role" name="role" onchange="toggleNewRoleInput()" required>
           
            <option value="Receptionist">Receptionist</option>
            <option value="Other">Other</option>
        </select>

        <div id="new_role_container">
            <label for="new_role">New Role Name:</label>
            <input type="text" id="new_role" name="new_role">
        </div>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" required>

        <div >
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
        </div>

        <button type="submit">Add Staff</button>
    </form>
</div>

<script>
    function toggleNewRoleInput() {
        var roleSelect = document.getElementById("role");
        document.getElementById("new_role_container").style.display = (roleSelect.value === "Other") ? "block" : "none";
       
    }
</script>
</body>
</html>
