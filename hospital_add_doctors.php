<?php
session_start();
include 'config.php'; // Include database connection

// Ensure the doctor is logged in
if (!isset($_SESSION['email'])) {
    // Check if the remember_me_token cookie exists
    if (isset($_COOKIE['hospital_remember_me_token'])) {
        $token = $_COOKIE['hospital_remember_me_token'];

        // Verify the token in the database
        $sql = "SELECT email FROM hospitals WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $hospital = $result->fetch_assoc();
            $_SESSION['email'] = $hospital['email']; // Log in the doctor
        } else {
            header("Location: hospital_login.php");
            exit();
        }
    } else {
        header("Location: hospital_login.php");
        exit();
    }
}

// Get the doctor's email from the session
$hospital_email = $_SESSION['email'];

// Fetch doctor details from the database
$sql = "SELECT hospital_name, location, phone, doctors, timings, facilities, pharmacy_available, staff_count, email 
        FROM hospitals WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $hospital_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $hospital = $result->fetch_assoc();
} else {
    echo "Hospital not found!";
    exit();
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

    /* Layout for Sidebar and Main Content */
    .dashboard-container {
        display: flex;
        height: 100vh;
        align-items: flex-start;
        gap: 20px; /* Adds spacing between sidebar and calendar */
        padding: 20px;
    }
    
    /* Sidebar Styling */
    .sidebar {
        width: 260px;
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 20px;
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .main {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    .sidebar h3 {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #333;
    }
    
    .sidebar ul {
        list-style: none;
        padding-left: 0;
    }
    
    .sidebar ul li {
        padding: 10px;
        border-radius: 10px;
        cursor: pointer;
        transition: background 0.3s;
        font-size: 16px;
    }
    
    .sidebar ul li a {
            text-decoration: none;
            color: #333;
            font-size: 15px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px;
            border-radius: 6px;
            transition: 0.3s;
        }
    
    .sidebar ul li:hover,
    .sidebar ul li.active {
        background-color: #71c6d1;
        color: white;
        font-weight: bold;
    }
    
    .back-btn,
    .logout-btn {
        width: 100%;
        padding: 10px;
        background-color: #71c6d1;
        color: white;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: background 0.3s;
    }
    
    .back-btn:hover,
    .logout-btn:hover {
        background-color: #5baab7;
    }
    
    @media screen and (max-width: 768px) {
        .dashboard-container {
            flex-direction: column;
        }
        .sidebar {
            width: 100%;
            padding: 15px;
        }
    }
    
</style>
</head>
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
                <span class="user-name"><?php echo $greeting . ', ' . htmlspecialchars($hospital['hospital_name']) . '!'; ?></span>
        
                <div class="profile-dropdown">
                    <img src="media/hospital.png" alt="Profile" class="profile-icon" onclick="toggleDropdown()">
                    <div class="dropdown-menu" id="dropdownMenu">
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>
        </header>
        
        <div class="dashboard_container">
            <aside class="sidebar">
                <nav>
                  <div class="menu-section">
                    <ul>
                        <li><a href="#">Dashboard</a></li>
                        <li><a href="hospital_add_doctors.php">Doctors</a></li>
                        <li><a href="#">Staff</a></li>
                        <li><a href="#">Patients</a></li>
                        <li><a href="#">Financials</a></li>
                        <li><a href="#">Pricings</a></li>
                        <li><a href="#">Payrolls</a></li>
                        <li><a href="#">Widgets</a></li>
                        <li><a href="#">Timings</a></li>
                        <li><a href="#">Issues</a></li>
                        <li><a href="#">Settings</a></li>
                    </ul>
                  </div>
                </nav>
            </aside>
        </div>
        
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
</head>