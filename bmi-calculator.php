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
    echo "User not found!";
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
            background-color: #F8F9FC;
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
            font-size: 16px;
            text-align: left;
            font-family: 'Poppins', sans-serif;
        }
        .greeting-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
        }
        .greeting-name {
            padding: 1px;
            font-size: 16px;
            color: red;
            font-family: 'Poppins', serif;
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
        color: red;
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

.image-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 150px; /* Full viewport height */
            margin-top: 230px;
        }
        img {
            max-width: 100%;
            height: auto;
        }
        
        
.bmi-container {
        background: #ffffff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        text-align: center;
        width: 80%;
        max-width: 350px;
        margin: 20px auto;
        font-family: 'Poppins', sans-serif;
    }
    .bmi-container h2 {
        color: black;
        margin-bottom: 15px;
        font-family: 'Poppins', sans-serif;
    }
    input {
        width: calc(100% - 20px);
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
    }
    button {
        background: #7DD1CF;
        color: white;
        border: none;
        padding: 12px;
        width: 100%;
        cursor: pointer;
        font-size: 16px;
        border-radius: 25px;
        transition: background 0.3s ease;
    }
    button:hover {
        background: #0056b3;
    }
    .result {
        margin-top: 15px;
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }
    .bmi-value {
        color: #007BFF;
        font-size: 20px;
    }
    .bmi-category {
        font-size: 18px;
        font-weight: bold;
    }
    </style>
</head>
<body>
    
    <div class="desktop-message">
    This Page is only available on mobile or tablet.  
    <a href="https://sayhet.com">Back To Home</a>
</div>

    
     <div class="mobile-content">
    <div class="header">SAYHET</div>
    
    
    <div class="bmi-container">
    <h2>BMI Calculator</h2>
    <label for="weight">Weight (kg):</label>
    <input type="number" id="weight" placeholder="Enter your weight" required>

    <label for="height">Height (cm):</label>
    <input type="number" id="height" placeholder="Enter your height" required>

    <button onclick="calculateBMI()">Calculate BMI</button>

    <div class="result" id="bmiResult"></div>
</div>

<script>
    function calculateBMI() {
        let weight = document.getElementById("weight").value;
        let height = document.getElementById("height").value;

        if (weight === "" || height === "") {
            alert("Please enter both weight and height.");
            return;
        }

        height = height / 100; // Convert cm to meters
        let bmi = (weight / (height * height)).toFixed(2);
        let category = "";

        if (bmi < 18.5) {
            category = "Underweight 🟡";
        } else if (bmi < 24.9) {
            category = "Normal Weight ✅";
        } else if (bmi < 29.9) {
            category = "Overweight 🟠";
        } else {
            category = "Obese 🔴";
        }

        document.getElementById("bmiResult").innerHTML = `Your BMI: <span class="bmi-value">${bmi}</span> <br> Category: <span class="bmi-category">${category}</span>`;
    }
</script>

    
 
    
    
    
    
    
    
    
    <div class="bottom-nav">
        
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
        <a href="scan.php">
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
