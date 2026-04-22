<?php
session_start();
include 'config.php'; // Include database connection
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Ensure the doctor is logged in
if (!isset($_SESSION['email'])) {
    // Check if the remember_me_token cookie exists
    if (isset($_COOKIE['doctor_remember_me_token'])) {
        $token = $_COOKIE['doctor_remember_me_token'];

        // Verify the token in the database
        $sql = "SELECT email FROM doctors WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $doctor = $result->fetch_assoc();
            $_SESSION['email'] = $doctor['email']; // Log in the doctor
        } else {
            header("Location: doctor_login.php");
            exit();
        }
    } else {
        header("Location: doctor_login.php");
        exit();
    }
}

// Get the doctor's email from the session
$doctor_email = $_SESSION['email'];

// Fetch doctor details from the database
$sql = "SELECT id, first_name, last_name, dob, mobile, sex, blood_group, mci_number, state_council, 
               ug_college, pg_college, degree, experience, speciality, hospital_name, location, city, email, profile_image
        FROM doctors WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $doctor_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $doctor = $result->fetch_assoc();
    $doctor_id = $doctor['id']; // Save doctor ID in a variable
} else {
    echo "Doctor not found!";
    exit();
}

$query = "SELECT a.id, a.user_id, a.appointment_date, a.appointment_time, 
                 u.first_name, u.last_name, u.dob, u.sex 
          FROM appointments a 
          JOIN users u ON a.user_id = u.id 
          WHERE a.doctor_id = ?";


$stmt = $link->prepare($query);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result_appointments = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medical Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Helvetica, Arial, sans-serif;
    }

    body {
        display: flex;
        min-height: 100vh;
        background-color: #eaf7ff;
    }

    .sidebar {
        width: 260px;
        background-color: #f8f9fa;
        padding: 20px;
        height: 100vh; /* Full height of viewport */
        position: fixed; /* Keeps it fixed to the screen */
        top: 0;
        left: 0;
        display: flex;
        flex-direction: column;
       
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
    }
    
    .image_container {
        text-align: center;
    }
    
    .logo {
        width: 100px; /* Adjust as needed */
        margin-bottom: 15px;
        border-radius: 25px;
        padding-top: 100px;
        border-radius: 25px;
    }

    .sidebar ul li:hover, .sidebar ul li.active {
        background-color: #71c6d1;
        color: white;
    }

    .content {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        padding-top: 110px;
        margin-left: 260px; /* Same width as the sidebar */
    }

    .page {
        display: none;
    }

    .page.active {
        display: block;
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
    border-radius: 50%;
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
        <span class="user-name"><?php echo $greeting . ', Dr. ' . htmlspecialchars($doctor['first_name']) . '!'; ?></span>
    </div>

    <div class="profile-section">
        <div class="profile-dropdown">
            <img src="<?php echo !empty($doctor['profile_image']) ? htmlspecialchars($doctor['profile_image']) : 'media/doctor.png'; ?>" 
             alt="Profile" 
             class="profile-icon" 
             onclick="toggleDropdown()">

            <div class="dropdown-menu" id="dropdownMenu">
                <a href="doctor_account_info.php">Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</header>

        
    <aside class="sidebar">
        <div class="image_container">
        <img src="media/logo.png" alt="Logo" class="logo">
        </div>
        <ul>
    <li class="menu-item active" data-page="dashboard">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </li>
    <li class="menu-item" data-page="appointments">
        <i class="fas fa-calendar-check"></i> Appointments
    </li>
    <li class="menu-item" data-page="ipd">
        <i class="fas fa-procedures"></i> IPD
    </li>
    <li class="menu-item" data-page="medicines">
        <i class="fas fa-pills"></i> Medicines
    </li>
    <li class="menu-item" data-page="medicines">
        <i class="fas fa-user-injured"></i> My Patients
    </li>
    <li class="menu-item" data-page="medicines">
        <i class="fas fa-calendar-alt"></i> Calendar
    </li>
    <li class="menu-item" data-page="medicines">
        <i class="fas fa-notes-medical"></i> Clinical Notes
    </li>
    <li class="menu-item" data-page="medicines">
        <i class="fas fa-ambulance"></i> Emergency Case
    </li>
    <li class="menu-item" data-page="medicines">
        <i class="fas fa-flask"></i> Laboratories
    </li>
</ul>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    </aside>
    
    <div class="content">
        <div id="dashboard" class="page active">
            
        
        </div>
        <div id="appointments" class="page">
            
            <div class="container mt-4">
    <?php
$today = new DateTime();
$today_str = $today->format('Y-m-d');
$next_five_days = [];

for ($i = 0; $i < 5; $i++) {
    $date = clone $today;
    $date->modify("+$i day");
    $formatted_date = $date->format('D j'); // Example: MON 5
    $date_value = $date->format('Y-m-d');

    $next_five_days[] = [
        'display' => $formatted_date,
        'value' => $date_value
    ];
}

// Organizing appointments by date
$appointments_by_date = [];
if ($result_appointments->num_rows > 0) {
    while ($appointment = $result_appointments->fetch_assoc()) {
        $appointments_by_date[$appointment['appointment_date']][] = $appointment;
    }
}
?>

<h2 class="mb-4">Appointments</h2>

<!-- Date Tabs -->
<ul class="nav nav-tabs" id="appointmentTabs">
    <?php foreach ($next_five_days as $index => $day): ?>
        <li class="nav-item">
            <a class="nav-link <?php echo ($index === 0) ? 'active' : ''; ?>" 
               data-date="<?php echo $day['value']; ?>" 
               href="#">
                <?php echo $day['display']; ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<!-- Appointments Display -->
<div class="tab-content mt-3">
    <?php foreach ($next_five_days as $index => $day): 
        $date_value = $day['value'];
        $is_active = ($index === 0) ? 'active' : 'd-none';
    ?>
        <div class="row appointment-list <?php echo $is_active; ?>" id="appointments-<?php echo $date_value; ?>">
            <?php if (!empty($appointments_by_date[$date_value])): 
                foreach ($appointments_by_date[$date_value] as $appointment):
                    $dob = new DateTime($appointment['dob']);
                    $age = $today->diff($dob)->y;
                    $full_name = htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']);
            ?>
                <div class="col-12 mb-3">
    <a href="appointment_details.php?id=<?php echo htmlspecialchars($appointment['user_id']); ?>" class="text-decoration-none">
        <div class="card shadow-sm border-0 p-3" style="width: 100%; cursor: pointer;">
            <div class="d-flex justify-content-between">
                <h5 class="text-primary m-0">Patient: <?php echo htmlspecialchars($full_name); ?></h5>
                <p class="text-muted m-0">
                    <strong><?php echo htmlspecialchars($appointment['appointment_date']); ?></strong> | 
                    <strong><?php echo htmlspecialchars($appointment['appointment_time']); ?></strong>
                </p>
            </div>
            <div class="mt-2">
                <p class="m-0"><strong>Age:</strong> <?php echo htmlspecialchars($age); ?> years</p>
                <p class="m-0"><strong>Sex:</strong> <?php echo htmlspecialchars($appointment['sex']); ?></p>
            </div>
        </div>
    </a>
</div>

            <?php endforeach; else: ?>
                <p>No appointments found for this date.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<!-- JavaScript for Tabs -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".nav-link").forEach(tab => {
        tab.addEventListener("click", function (e) {
            e.preventDefault();
            let date = this.getAttribute("data-date");

            // Remove active class from all tabs and appointment lists
            document.querySelectorAll(".nav-link").forEach(t => t.classList.remove("active"));
            document.querySelectorAll(".appointment-list").forEach(l => l.classList.add("d-none"));

            // Set active tab and show corresponding appointments
            this.classList.add("active");
            document.getElementById("appointments-" + date).classList.remove("d-none");
        });
    });
});
</script>

</div>
           
        </div>
        <div id="ipd" class="page">
            
            <div class="d-flex justify-content-center align-items-center vh-100">
            <img src="media/coming_soon.png" alt="Coming Soon" class="img-fluid" style="max-width: 50%;">
        </div>

        </div>
        <div id="medicines" class="page">
            <div class="d-flex justify-content-center align-items-center vh-100">
            <img src="media/coming_soon.png" alt="Coming Soon" class="img-fluid" style="max-width: 50%;">
        </div>
        
        
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        // Load last active menu item and page from localStorage
        const lastActiveMenu = localStorage.getItem("activeMenu");
        const lastActivePage = localStorage.getItem("activePage");

        if (lastActiveMenu && lastActivePage) {
            document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));

            const menuItem = document.querySelector(`.menu-item[data-page="${lastActivePage}"]`);
            const page = document.getElementById(lastActivePage);

            if (menuItem && page) {
                menuItem.classList.add('active');
                page.classList.add('active');
            }
        }

        // Menu click event
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function () {
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');

                document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
                const pageId = this.getAttribute('data-page');
                document.getElementById(pageId).classList.add('active');

                // Store active menu item and page in localStorage
                localStorage.setItem("activeMenu", this.getAttribute('data-page'));
                localStorage.setItem("activePage", pageId);
            });
        });

        function toggleDropdown() {
            var dropdown = document.getElementById("dropdownMenu");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }

        // Close dropdown when clicking outside
        document.addEventListener("click", function (event) {
            var dropdown = document.getElementById("dropdownMenu");
            var profileIcon = document.querySelector(".profile-icon");
            if (!profileIcon.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.style.display = "none";
            }
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Load last active menu item and page from localStorage
        const lastActiveMenu = localStorage.getItem("activeMenu");
        const lastActivePage = localStorage.getItem("activePage");

        if (lastActiveMenu && lastActivePage) {
            document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));

            const menuItem = document.querySelector(`.menu-item[data-page="${lastActivePage}"]`);
            const page = document.getElementById(lastActivePage);

            if (menuItem && page) {
                menuItem.classList.add('active');
                page.classList.add('active');
            }
        }

        // Menu click event
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function () {
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');

                document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
                const pageId = this.getAttribute('data-page');
                document.getElementById(pageId).classList.add('active');

                // Store active menu item and page in localStorage
                localStorage.setItem("activeMenu", this.getAttribute('data-page'));
                localStorage.setItem("activePage", pageId);
            });
        });

        function toggleDropdown() {
            var dropdown = document.getElementById("dropdownMenu");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }

        // Close dropdown when clicking outside
        document.addEventListener("click", function (event) {
            var dropdown = document.getElementById("dropdownMenu");
            var profileIcon = document.querySelector(".profile-icon");
            if (!profileIcon.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.style.display = "none";
            }
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
