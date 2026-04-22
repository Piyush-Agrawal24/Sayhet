<?php
session_start();
include 'config.php'; // Database connection

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['remember_me_token'])) {
        $token = $_COOKIE['remember_me_token'];
        $sql = "SELECT email FROM users WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['email'] = $user['email'];
        } else {
            header("Location: patient_login.php");
            exit();
        }
    } else {
        header("Location: patient_login.php");
        exit();
    }
}

$user_email = $_SESSION['email'];

// Fetch user ID
$sql = "SELECT id, first_name, last_name FROM users WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    $full_name = $user['first_name'] . " " . $user['last_name'];
} else {
    echo "User not found!";
    exit();
}


// Handle new reminder submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medicine_name = $_POST['medicine'];
    $time = $_POST['time'];
    $dosage = $_POST['dosage'];
    $repeat_schedule = $_POST['repeat'];

    if (empty($medicine_name) || empty($time) || empty($dosage) || empty($repeat_schedule)) {
        echo "All fields are required!";
        exit();
    }

    // Insert into medicine_schedule table
    $sql = "INSERT INTO medicine_schedule (user_id, medicine_name, dosage, time, repeat_schedule) VALUES (?, ?, ?, ?, ?)";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("issss", $user_id, $medicine_name, $dosage, $time, $repeat_schedule);
    
    if ($stmt->execute()) {
        header("Location: patient_existing_reminders.php"); // Redirect to reminders page after adding
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medical Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
   <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
</head>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Helvetica, Arial, sans-serif;
    }

    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        background-color: #eaf7ff;
    }

    .container {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 20px;
    }

    .header {
        width: 100%;
        padding: 10px 20px;
        background-color: #f8f9fa;
        border-radius:20px;
    }
    
    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo img {
        height: 50px;
        border-radius:20px;
    }

    .profile-section {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .profile-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    .user-name {
        font-weight: bold;
        font-size:auto;
    }
    
        .profile-section {
        position: relative;
        display: flex;
        align-items: center;
    }

    .profile-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        margin-left: 10px;
    }

    .profile-dropdown {
        position: relative;
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        top: 50px;
        right: 0;
        background: white;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 5px;
        overflow: hidden;
        width: 120px;
    }

    .dropdown-menu a {
        display: block;
        padding: 10px;
        color: black;
        text-decoration: none;
        transition: 0.3s;
    }

    .dropdown-menu a:hover {
        background: #f0f0f0;
    }
    
    .input-group {
        margin-bottom: 15px;
    }
    label {
        font-weight: bold;
    }
    input, select, button {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        background-color: #007bff;
        color: white;
        cursor: pointer;
    }
    button:hover {
        background-color: #0056b3;
    }
    
    h2{
        margin-top: 20px;
    }
    
    .saved-reminder { 
        font-size: 24px; 
        font-weight: bold; 
        margin-bottom: 20px; 
        
    }
    .reminder-card { 
        background: white; 
        padding: 15px; 
        border-radius: 10px; 
        margin-bottom: 10px; 
        box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1); 
        
    }
    .reminder-card h3 { 
        margin-bottom: 5px; 
        
    }
    .reminder-card p { 
        font-size: 14px; 
        color: #555; 
        
    }
    .add-button { 
        display: block; 
        width: 100%; 
        background: #007bff; 
        color: white; 
        padding: 12px; 
        border-radius: 5px; 
        text-align: center; 
        text-decoration: none; 
        font-size: 18px; 
        margin-top: 10px; 
        
    }
    .add-button:hover { 
        background: #0056b3; 
        
    }
</style>

<body>
  <div class="container">
    
    <header>
        <div class="header-container">
        <div class="logo">
        <img src="media/logo.png" alt="Logo">
        </div>
            <div class="profile-section">
                <?php 
                $hour = date("H");
                if ($hour < 12) {
                    $greeting = "Good morning";
                } elseif ($hour < 18) {
                    $greeting = "Good afternoon";
                } else {
                    $greeting = "Good evening";
                }
                ?>
                <span class="user-name"><?php echo $greeting . ', ' . htmlspecialchars($user['first_name']) . '!'; ?></span>
        
                <div class="profile-dropdown">
                    <img src="media/student.png" alt="Profile" class="profile-icon" onclick="toggleDropdown()">
                    <div class="dropdown-menu" id="dropdownMenu">
                        <a href="patient_account_info.php">Profile</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <h2>Add Reminder</h2>
    <form action="patient_add_reminders" method="POST">
        <div class="input-group">
            <label for="medicine">Medicine Name</label>
            <input type="text" id="medicine" name="medicine" required>
        </div>
        <div class="input-group">
            <label for="time">Time</label>
            <input type="time" id="time" name="time" required>
        </div>
        <div class="input-group">
            <label for="dosage">Dosage:</label>
            <input type="text" name="dosage" required>
        </div>
        <div class="input-group">
            <label for="repeat">Repeat</label>
            <select id="repeat" name="repeat">
                <option value="never">Never</option>
                <option value="daily">Daily</option>
                <option value="weekly">Weekly</option>
                <option value="Custom">Custom</option>
            </select>
        </div>
        <button type="submit">Set Reminder</button>
    </form>
  </div>
    
    <script>
        function toggleDropdown() {
            var dropdown = document.getElementById("dropdownMenu");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }
    
        // Close dropdown when clicking outside
        document.addEventListener("click", function(event) {
            var dropdown = document.getElementById("dropdownMenu");
            var profileIcon = document.querySelector(".profile-icon");
            if (!profileIcon.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.style.display = "none";
            }
        });
    </script>
</body>
</html>