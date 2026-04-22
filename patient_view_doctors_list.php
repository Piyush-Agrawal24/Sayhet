<?php
session_start();
include 'config.php'; // Include your database connection file

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    // Check if the remember_me_token cookie exists
    if (isset($_COOKIE['remember_me_token'])) {
        $token = $_COOKIE['remember_me_token'];

        // Verify the token in the database
        $sql = "SELECT email FROM users WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $token); // Token is stored as-is
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['email'] = $user['email']; // Log in the user
        } else {
            // If the token doesn't match, redirect to login
            header("Location: patient_login.php");
            exit();
        }
    } else {
        // Redirect to login if no session or cookie
        header("Location: patient_login.php");
        exit();
    }
}

$user_email = $_SESSION['email'];
$sql = "SELECT first_name, last_name FROM users WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Get the selected speciality from the URL parameter
$speciality = isset($_GET['speciality']) ? $_GET['speciality'] : '';

// Fetch doctors based on the speciality
$sql_doctors = "SELECT * FROM doctors WHERE speciality = ?";
$stmt_doctors = $link->prepare($sql_doctors);
$stmt_doctors->bind_param("s", $speciality);
$stmt_doctors->execute();
$doctor_result = $stmt_doctors->get_result();
$doctors = $doctor_result->fetch_all(MYSQLI_ASSOC);

// Check if no doctors are found for this specialty
$no_doctor_found = (count($doctors) === 0);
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
    body {
            font-family: Arial, sans-serif;
            margin: 0;
            margin-bottom: 60px;
            background-color: #f0f8ff;
        }
        .header {
            font-family: 'EB Garamond', serif;
            background-color: #71c6d1;
            padding: 10px;
            text-align: center;
            font-size: 24px;
            color: white;
            font-weight: bold;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;

        }
                .bottom-nav {
    display: flex;
    justify-content: space-around;
    align-items: center;
    background: white;
    padding: 10px 0;
    position: fixed;
    bottom: 0;
    width: 100%;
    box-shadow: 0px -2px 5px rgba(0, 0, 0, 0.1);
}

.nav-item {
    flex: 1; /* Ensures equal space for each icon */
    text-align: center;
}

.nav-item img {
    width: 28px; /* Adjust icon size */
    height: 28px;
    max-width: 100%; /* Ensures responsiveness */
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
    
    h2 {
      margin-bottom: 20px;
    }
    
    .doctor-cards {
          display: flex;
          flex-direction: column;
          gap: 15px;
          align-items: center;
      }
    
      .doctor-card {
          background: white;
          border-radius: 15px;
          width: 100%;
          display: flex;
          align-items: center;
          padding: 10px;
          box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.1);
          transition: 0.3s;
          text-decoration: none;
      }
    
      .doctor-card:hover {
          transform: scale(1.02);
          box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
      }
    
      .doctor-image {
          width: 50px;
          height: 50px;
          border-radius: 12px;
          object-fit: cover;
          margin-right: 15px;
      }
    
      .doctor-info {
          flex: 1;
          text-align: left;
      }
    
      .doctor-name {
          font-size: 18px;
          font-weight: 600;
          text-transform: lowercase;
          color: #333;
      }
    
      .doctor-degree {
          font-size: 14px;
          color: #777;
      }
    
      .doctor-experience {
          font-size: 14px;
          font-weight: bold;
          color: #0a3d62;
          
      }
    
      .hospital-info {
          background: #eaf5ff;
          padding: 8px;
          border-radius: 10px;
          display: flex;
          align-items: center;
          font-size: 14px;
          color: #34495e;
          margin-top: 8px;
      }
    
      .hospital-info i {
          color: #007bff;
          margin-right: 5px;
      }
    
      .no-doctor-message {
          font-size: 16px;
          font-weight: bold;
          color: red;
      }
</style>

</head>
<body>
    <div class="container">
        <div class="header">SAYHET</div>
        
        
        <div style="padding:30px;">
            
        <h3>Doctors in <?php echo htmlspecialchars($speciality); ?> Specialty</h3>

        <?php if ($no_doctor_found): ?>
            <p class="no-doctor-message">No doctor found in the <?php echo htmlspecialchars($speciality); ?> specialty.</p>
            <?php else: ?>
            <div class="doctor-cards">
                <?php foreach ($doctors as $doctor): ?>
                    <a href="patient_view_doctors_schedule.php?id=<?php echo $doctor['id']; ?>" class="doctor-card">
                        <img class="doctor-image" src="media/doctor.png" alt="Doctor">
                        <div class="doctor-info">
                            <p class="doctor-name"><?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?></p>
                            <p class="doctor-degree"><?php echo htmlspecialchars($doctor['degree'] ?: 'MBBS'); ?></p>
                            <p class="doctor-experience"><?php echo htmlspecialchars($doctor['experience']) . " yr Exp"; ?></p>
                            <div class="hospital-info">
                                <i class="fas fa-map-marker-alt"></i>
                                <?php echo htmlspecialchars($doctor['hospital_name'] . ', ' . $doctor['location']); ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
      <?php endif; ?>
    </div>
    
    </div>
    <div class="bottom-nav">
        <div class="nav-item">
            <a href="patient_dashboard.php">
                <img src="media/home1.png" alt="Home">
            </a>
        </div>
        <div class="nav-item">
            <a href="patient_records.php">
                <img src="media/clipboard.png" alt="Appointments">
            </a>
        </div>
        <div class="nav-item">
            <a href="patient_emergency_qr.php">
                <img src="media/qr-code.png" alt="Scan">
            </a>
        </div>
        <div class="nav-item">
            <a href="services.php">
                <img src="media/hospital.png" alt="Services">
            </a>
        </div>
        <div class="nav-item">
            <a href="patient_account_info.php">
                <img src="media/user.png" alt="Profile">
            </a>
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
</html>
