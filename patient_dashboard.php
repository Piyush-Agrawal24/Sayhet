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


// Get the user's email from the session
$user_email = $_SESSION['email'];

// Fetch user details from the database
$sql = "SELECT first_name, last_name, email FROM users WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $full_name = $user['first_name'] . " " . $user['last_name'];
    $email = $user['email'];
} else {
     header("Location: patient_login.php");
        exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
     <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>


    <title>Sayhet Health Dashboard</title>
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
        .greeting {
            padding: 10px;
            font-size: 18px;
            text-align: left;
            font-family: 'Poppins', sans-serif;
        }
        .greeting-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            max-width: 100%; /* Ensures it doesn't exceed the screen width */
            overflow: hidden; /* Hides overflow content */
            box-sizing: border-box; /* Includes padding in width calculations */
            flex-wrap: wrap; /* Wraps content if it's too wide */
        }

        .greeting-name {
            padding: 1px;
            font-size: 18px;
            color: red;
            font-family: 'Comic Sans MS', serif;
            font-weight: ;
            font-style: italic;
            
        }
        .grid-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr); /* 2 columns */
    gap: 10px;
    padding: 20px;
}

.grid-item {
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f9f9f9;
    border-radius: 10px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s;
    padding: 5px;
}

.grid-item:hover {
    transform: scale(1.05);
}

.grid-item img {
    width: 100%;  /* Full width of the container */
    height: 80px; /* Fixed height for a rectangular shape */
    object-fit: cover; /* Ensures images maintain aspect ratio */
    border-radius: 5px; /* Optional: Slight rounding */
}


.grid-item span {
    font-size: 16px;
    font-weight: bold;
    font-family: Arial, sans-serif;
}

        .online-consultation {
            text-align: center;
           margin-inline: 20px;
            
           
            border-radius: 10px;
           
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

        
        @media screen and (min-width: 768px) { /* For tablets and desktops */
    .mobile-content {
        display: none; /* Hide mobile content */
    }
    .desktop-message {
        display: block; /* Show desktop message */
        text-align: center;
        font-size: 20px;
        padding: 50px;
        color: black;
    }
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* First row: 3 items */
    gap: 20px;
    padding: 20px;
    text-align: center;
    justify-content: center;
}

.feature-item {
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* Second row: Center the last two items */
.feature-item:nth-child(4),
.feature-item:nth-child(5) {
    grid-column: span 1; /* Takes up one column */
    justify-self: center;
}

/* Icon Styling */
.feature-item img {
    width: 60px; /* Adjust size */
    height: auto;
}

/* Text Styling */
.feature-item p {
    font-size: 14px;
    margin-top: 5px;
    color: #333;
}





@media screen and (max-width: 767px) { /* For mobile screens */
    .desktop-message {
        display: none; /* Hide desktop message */
    }
    .mobile-content {
        display: block; /* Show mobile content */
    }
}


.ad-image {
    width: 100%; /* Make it responsive */
    max-height: 150px; /* Adjust height as needed */
    object-fit: cover; /* Ensure proper image fitting */
    margin-top: 10px; /* Add space above the ad */
    border-radius: 5px; /* Optional: rounded corners */
}

    </style>
</head>
<body>
    
    <div class="desktop-message">
   <img src="https://img.icons8.com/ios/452/iphone.png" alt="Mobile Icon" class="mobile-icon">
      <h1>This page is available on Mobile or Tablet only</h1>
      <p>Please visit this page on your mobile or tablet for the best experience.</p>
      <a href = "https://sayhet.com/patient_login">Back ⬅️</a>
</div>

    
     <div class="mobile-content">
    <div class="header">SAYHET</div>
    
    <div class="greeting-container">
    <div class="greeting-message">
    <?php 
    date_default_timezone_set('Asia/Kolkata'); // Set timezone to IST
    $hour = date("H");

    if ($hour < 12) {
        $greeting = "Good morning";
    } elseif ($hour < 18) {
        $greeting = "Good afternoon";
    } else {
        $greeting = "Good evening";
    }
    ?>
    <span class="greeting">
        <?php echo $greeting . ', <span class="greeting-name">' . htmlspecialchars($user['first_name']) . '</span>!'; ?>
    </span>
</div>

    <div class="search-icon" style="font-size:22px;">
        <i class="fas fa-search"></i> <!-- Font Awesome icon -->
    </div>
</div>



    
    <div class="grid-container">
        <a href="patient_book_appointment.php">
    <div class="grid-item">
        <img src="media/feature4.webp" alt="Book Appointment">
    </div>
    </a>
    <a href="health_tips.php">
    <div class="grid-item">
        <img src="media/feature5.jpeg" alt="Health Tips">
    </div>
    </a>
    <a href="pharmacy.php">
    <div class="grid-item">
        <img src="media/feature6.jpg" alt="Pharmacy">
    </div>
    </a>
    <a href="health_insurance.php">
    <div class="grid-item">
        <img src="media/insurance.jpg" alt="Health Insurance">
    </div>
    </a>
</div>


    
    <div class="online-consultation">
    
    <img src="media/ad-banner.png" alt="Advertisement" class="ad-image">
</div>

    
    <div class="feature-grid">
    <a href="bmi-calculator.php" class="feature-item">
        <img src="media/gauge.png" alt="BMI Meter">
        <p>BMI Meter</p>
    </a>
    <a href="patient_existing_reminders.php" class="feature-item">
        <img src="media/reminder.png" alt="Reminders">
        <p>Appointments</p>
    </a>
    <a href="my-vitals.php" class="feature-item">
        <img src="media/vital-signs.png" alt="My Vitals">
        <p>My Vitals</p>
    </a>
    <a href="heart-rate.php" class="feature-item">
        <img src="media/heart-rate.png" alt="Heart Rate">
        <p>Heart Rate</p>
    </a>
    <a href="periods.php" class="feature-item">
        <img src="media/pms.png" alt="Periods">
        <p>Periods</p>
    </a>
    <a href="insulin.php" class="feature-item">
        <img src="media/vaccine.png" alt="Insulin">
        <p>Insulin Dosage</p>
    </a>
</div>



<div class="online-consultation">
    
    <img src="media/ad-banner1.jpg" alt="Advertisement" class="ad-image">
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

</div>

    
    </div>
</body>
</html>
