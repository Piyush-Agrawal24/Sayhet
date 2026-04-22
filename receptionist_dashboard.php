<?php
session_start();
include 'config.php';

// Get the logged-in receptionist's email
$receptionist_email = $_SESSION['email'];

// Fetch the hospital_id of the logged-in receptionist
$sql = "SELECT hospital_id, first_name FROM hospital_staff WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $receptionist_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $receptionist = $result->fetch_assoc();
    $hospital_id = $receptionist['hospital_id'];
} else {
    echo "Receptionist not found!";
    exit();
}

$_SESSION['hospital_id'] = $receptionist['hospital_id'];

// Fetch all doctors for this hospital
$doctor_stmt = $link->prepare("SELECT id, first_name FROM doctors WHERE hospital_id = ?");
$doctor_stmt->bind_param("i", $hospital_id);
$doctor_stmt->execute();
$doctors_result = $doctor_stmt->get_result();
$doctors = $doctors_result->fetch_all(MYSQLI_ASSOC);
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
    margin-top:100px;
    }
    
   .header {
    width: 100%;
    padding: 15px 20px;
    background-color: #f8f9fa;
    
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
}

.greeting {
    font-size: 1.5rem; /* Increase text size */
    font-weight: bold;
    color: #333;
}

.profile-section {
    display: flex;
    align-items: center;
}

.profile-icon {
    width: 60px; /* Increase profile icon size */
    height: 60px;
   
    cursor: pointer;
}

.dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    background: white;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    overflow: hidden;
}

.profile-dropdown {
    position: relative;
}

.profile-dropdown:hover .dropdown-menu {
    display: block;
}

.dropdown-menu a {
    display: block;
    padding: 10px 15px;
    color: #333;
    text-decoration: none;
}

.dropdown-menu a:hover {
    background: #eee;
}

    
    /* Layout for Sidebar and Main Content */
    .dashboard-container {
    display: flex;
    height: 100vh;
    }
    
    /* Sidebar Styling */
    .sidebar {
    width: 260px;
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 20px;
    margin-top: 40px;
    height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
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
    
    /* Main Content Styling */
    .content {
    flex: 1;
    padding: 20px;
    overflow-y: auto; /* Enables scrolling if content overflows */
    }
    
    h1 {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
    }
    
    /* Schedule Grid */
    .schedule-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    padding: 20px;
    }
    
    .day-card {
    background-color: #f9f9f9;
    border-radius: 10px;
    padding: 15px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    gap: 10px;
    }
    
    .day-card label {
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 10px;
    }
    
    .day-card select,
    .day-card input {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    width: 100%;
    }
    
    /* Lunch Settings */
    .lunch-settings {
    margin-top: 20px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 10px;
    }
    
    .lunch-settings h2 {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 10px;
    }
    
    .lunch-settings select {
    padding: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 14px;
    }
    
    .lunch-settings ul {
    list-style-type: disc;
    padding-left: 20px;
    font-size: 14px;
    }
    
    .lunch-settings label {
    display: block;
    margin-top: 10px;
    font-size: 14px;
    }
    
    /* Responsive Design */
    @media screen and (max-width: 768px) {
    .dashboard-container {
    flex-direction: column;
    }
    
    .sidebar {
    width: 100%;
    height: auto;
    }
    
    .content {
    padding: 15px;
    }
    
    .schedule-grid {
    grid-template-columns: 1fr; /* Single column on smaller screens */
    }
    }
    
    .doctor-scroll-container {
        display: flex;
        overflow-x: auto;
        white-space: nowrap;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 10px;
    }
    .doctor-scroll-container button {
        margin: 5px;
        padding: 10px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .doctor-scroll-container button:hover {
        background: #0056b3;
    }
    .appointment-table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
    }
    .appointment-table th, .appointment-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }
    .appointment-table th {
        background: #007bff;
        color: white;
    }

</style>
</head>
<body>
    
    <header class="header">
    <div class="greeting">
        <?php 
        date_default_timezone_set('Asia/Kolkata'); // Set timezone to IST (Indian Standard Time)
        $hour = date("H");
        if ($hour < 12) {
            $greeting = "Good morning";
        } elseif ($hour < 18) {
            $greeting = "Good afternoon";
        } else {
            $greeting = "Good evening";
        }
        ?>
        <span class="user-name"><?php echo $greeting . ', User!'; ?></span>
    </div>

    <div class="profile-section">
        <div class="profile-dropdown">
            <img src="media/hospital.png" 
             alt="Profile" 
             class="profile-icon" 
             onclick="toggleDropdown()">

            <div class="dropdown-menu" id="dropdownMenu">
                
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</header>


    <div class="container">
    
        
        
      
        
        
        <div class="doctor-scroll-container">
          
            <?php foreach ($doctors as $doctor) { ?>
                <button onclick="fetchAppointments(<?php echo $doctor['id']; ?>)"> Dr. <?php echo htmlspecialchars($doctor['first_name']); ?></button>
            <?php } ?>
        </div>
        
        <h2>Appointments</h2>
        <table class="appointment-table">
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                   
                </tr>
            </thead>
            <tbody id="appointment-list">
                <!-- Appointments will be loaded here via AJAX -->
            </tbody>
        </table>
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
        
        function fetchAppointments(doctorId = 'all') {
            const hospitalId = <?php echo $_SESSION['hospital_id']; ?>; // Fetch from session
        
            fetch('fetch_appointments', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `hospital_id=${hospitalId}&doctor_id=${doctorId}`
            })
            .then(response => response.json())
            .then(data => {
                console.log(data); // Debug output
                displayAppointments(data);
            })
            .catch(error => console.error('Error fetching appointments:', error));
        }
        
        function displayAppointments(data) {
            let appointmentsContainer = document.getElementById("appointment-list"); // Target the correct table body
            appointmentsContainer.innerHTML = ""; // Clear previous data
        
            if (data.length === 0) {
                appointmentsContainer.innerHTML = "<tr><td colspan='5'>No appointments found.</td></tr>";
                return;
            }
        
            data.forEach(appointment => {
                let row = `
                    <tr>
                        <td>${appointment.patient_name}</td>
                        <td>${appointment.doctor_name}</td>
                        <td>${appointment.appointment_date}</td>
                        <td>${appointment.appointment_time}</td>
                       
                    </tr>
                `;
                appointmentsContainer.innerHTML += row;
            });
        }

    </script>
</body>
</head>