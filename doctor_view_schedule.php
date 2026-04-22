<?php
session_start();
include 'config.php'; // Database connection

// Ensure the doctor is logged in
if (!isset($_SESSION['email'])) {
    header("Location: doctor_login.php");
    exit();
}

$doctor_email = $_SESSION['email'];

// Fetch doctor ID
$sql = "SELECT id, first_name FROM doctors WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $doctor_email);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();
$doctor_id = $doctor['id'] ?? null;
$doctor_name = $doctor['first_name'] ?? 'Doctor';

if (!$doctor_id) {
    echo "Doctor not found!";
    exit();
}

// Fetch existing schedules
$schedules = [];
$sql = "SELECT schedule_date, start_time, end_time FROM doctor_schedule WHERE doctor_id = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $schedules[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Schedule</title>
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
        
        /* Calendar */
        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            width: 100%; /* Ensures it takes up the available space */
            max-width: 900px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .day {
            border: 1px solid #ddd;
            padding: 15px;
            min-height: 100px;
            background: #e3f2fd;
            cursor: pointer;
            text-align: center;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
        }
        
        .day:hover {
            background: #cfe8fc;
        }
        
        .schedule {
            background: #4caf50;
            color: white;
            padding: 5px;
            margin-top: 5px;
            border-radius: 5px;
            font-size: 14px;
        }
        
        /* Form Styling */
        #scheduleForm {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }
        
        #scheduleForm input {
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        
        #scheduleForm button {
            padding: 10px 15px;
            background-color: #71c6d1;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        #scheduleForm button:hover {
            background-color: #5baab7;
        }
        
        /* Responsive */
        @media screen and (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                padding: 15px;
            }
            .calendar {
                grid-template-columns: repeat(4, 1fr);
            }
            #scheduleForm {
                flex-direction: column;
                align-items: center;
            }
            #scheduleForm input {
                width: 90%;
            }
        }
        
        .calendar-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); width: 90%; max-width: 800px; margin: 20px auto; }
        .calendar { display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; }
        .day { background: #e3f2fd; padding: 15px; min-height: 100px; text-align: center; font-weight: bold; border-radius: 8px; }
        .schedule { background: #4caf50; color: white; padding: 5px; margin-top: 5px; border-radius: 5px; font-size: 14px; }
    </style>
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
                    <span class="user-name"><?php echo $greeting . ', ' . htmlspecialchars($doctor['first_name']) . '!'; ?></span>
            
                    <div class="profile-dropdown">
                        <img src="media/doctor.png" alt="Profile" class="profile-icon" onclick="toggleDropdown()">
                        <div class="dropdown-menu" id="dropdownMenu">
                            <a href="doctor_account_info.php">Profile</a>
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="dashboard-container">
            <aside class="sidebar">
                <nav>
                    <div class="menu-section">
                        <ul>
                            <li><a href="doctor_dashboard.php">Appointments</a></li>
                            <li><a href="#">IPD</a></li>
                            <li><a href="#">Medicines</a></li>
                            <li><a href="#">My Patients</a></li>
                            <li><a href="doctor_schedule.php">My Schedule</a></li>
                        </ul>
                    </div>
                </nav>
            </aside>
        
            <div class="calendar-container">
                <h2>My Schedule</h2>
                <div class="calendar" id="calendar"></div>
            </div>
            <a href="doctor_schedule.php"><button>Create Schedule</button></a>
        </div>

    </div>
    
    <script>
        const calendar = document.getElementById("calendar");
        const schedules = <?php echo json_encode($schedules); ?>;

        function generateCalendar() {
            calendar.innerHTML = "";
            let today = new Date();
            let year = today.getFullYear();
            let month = today.getMonth();
            let daysInMonth = new Date(year, month + 1, 0).getDate();

            for (let i = 1; i <= daysInMonth; i++) {
                let dayDiv = document.createElement("div");
                dayDiv.classList.add("day");
                dayDiv.textContent = i;

                let date = `${year}-${String(month + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;

                schedules.forEach(s => {
                    if (s.schedule_date === date) {
                        let slot = document.createElement("div");
                        slot.classList.add("schedule");
                        slot.textContent = `${s.start_time} - ${s.end_time}`;
                        dayDiv.appendChild(slot);
                    }
                });

                calendar.appendChild(dayDiv);
            }
        }

        document.addEventListener("DOMContentLoaded", generateCalendar);
    </script>
</body>
</html>
