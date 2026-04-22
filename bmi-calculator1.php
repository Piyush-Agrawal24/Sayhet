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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }

        body {
            background-color: #f0f6ff;
            color: #444;
            max-width: 500px;
            margin: 0 auto;
            margin-bottom: 60px;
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

        .title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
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

        .title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin: 10px;
        }

        .gauge-container {
            background-color: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            position: relative;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .gauge {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .gauge-img {
            width: 100%;
            max-width: 500px; /* Adjust width as needed */
            height: auto;
        }   

        .gauge-arrow {
            position: absolute;
            bottom: 15px;
            left: 50%;
            width: 120px;
            height: 6px;
            background-color: #0066cc;
            transform-origin: left center;
            transform: rotate(-180deg);
            border-radius: 6px;
            transition: transform 1s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 10;
        }

        .gauge-arrow::after {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 12px;
            height: 12px;
            background-color: #0066cc;
            border-radius: 50%;
        }

        .input-section {
            margin-bottom: 30px;
            background-color: white;
            padding: 10px 10px;
            border-radius: 20px;
        }

        .input-label {
            font-size: 20px;
            font-weight: bold;
            color: #444;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .input-container {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .input-field {
            flex: 1;
            background-color: #F5FAFE;
            border: none;
            border-radius: 10px;
            padding: 15px;
            font-size: 24px;
            color: #888;
            text-align: center;
        }

        .input-unit {
            margin-left: 10px;
            font-size: 18px;
            color: #666;
            width: 40px;
        }

        .slider-container {
            width: 100%;
            padding: 10px 0;
        }

        .slider {
            -webkit-appearance: none;
            width: 100%;
            height: 4px;
            background: #ddd;
            outline: none;
            border-radius: 4px;
            background: #BFD6F6;
        }

        .slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            background: #0066cc;
            border-radius: 50%;
            cursor: pointer;
        }

        .unit-toggle {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
        }

        .unit-toggle-container {
            display: flex;
            background-color: #f0f6ff;
            border-radius: 20px;
            overflow: hidden;
        }

        .unit-toggle-btn {
            padding: 8px 20px;
            font-size: 16px;
            border: none;
            background: none;
            cursor: pointer;
            color: #666;
        }

        .unit-toggle-btn.active {
            background-color: white;
            color: #0066cc;
            font-weight: 500;
        }

        .calculate-btn {
            width: 100%;
            background-color: #5aafff;
            color: white;
            border: none;
            border-radius: 30px;
            padding: 18px;
            font-size: 20px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s;
        }

        .calculate-btn:hover {
            background-color: #4a9eff;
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

        .result {
            font-size: 18px;
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
            color: #444;
            height: 25px;
        }

        .bmi-value {
            color: #007BFF;
            font-size: 20px;
        }
        .bmi-category {
            font-size: 18px;
            font-weight: bold;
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

        @media screen and (max-width: 767px) { /* For mobile screens */
            .desktop-message {
                display: none; /* Hide desktop message */
            }
            .mobile-content {
                display: block; /* Show mobile content */
            }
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

        <div class="title">
            <div class="title">BMI</div>
        </div>

        <div class="gauge-container">
            <div class="gauge">
                <img src="./media/bmi-chart.png" alt="BMI Chart" class="gauge-img">
                <div class="gauge-arrow" id="gauge-arrow"></div>
            </div>
        </div>

        <div class="input-section">
            <div class="input-label">Weight</div>
            <div class="input-container">
                <input type="number" id="weight-input" class="input-field" value="0">
                <div class="input-unit">kg</div>
            </div>
            <div class="slider-container">
                <input type="range" min="0" max="200" value="0" class="slider" id="weight-slider">
            </div>
        </div>

        <div class="input-section">
            <div class="input-label">Height</div>
            <div class="unit-toggle">
                <div class="unit-toggle-container">
                    <button class="unit-toggle-btn active" id="cm-btn">cm</button>
                    <button class="unit-toggle-btn" id="feet-btn">feet</button>
                </div>
            </div>
            <div class="input-container">
                <input type="number" id="height-input" class="input-field" value="0">
                <div class="input-unit" id="height-unit">cm</div>
            </div>
            <div class="slider-container">
                <input type="range" min="0" max="250" value="0" class="slider" id="height-slider">
            </div>
        </div>

        <button class="calculate-btn" id="calculate-btn">Calculate BMI</button>
        <div class="result" id="result"></div>
        <br>
    

    <script>
        // Get DOM elements
        const weightInput = document.getElementById('weight-input');
        const weightSlider = document.getElementById('weight-slider');
        const heightInput = document.getElementById('height-input');
        const heightSlider = document.getElementById('height-slider');
        const cmBtn = document.getElementById('cm-btn');
        const feetBtn = document.getElementById('feet-btn');
        const heightUnit = document.getElementById('height-unit');
        const calculateBtn = document.getElementById('calculate-btn');
        const gaugeArrow = document.getElementById('gauge-arrow');
        const resultDiv = document.getElementById('result');

        // Unit conversion flag
        let isCm = true;

        // Sync input and slider for weight
        weightInput.addEventListener('input', function() {
            weightSlider.value = this.value;
        });

        weightSlider.addEventListener('input', function() {
            weightInput.value = this.value;
        });

        // Sync input and slider for height
        heightInput.addEventListener('input', function() {
            heightSlider.value = isCm ? this.value : this.value * 30.48;
        });

        heightSlider.addEventListener('input', function() {
            heightInput.value = isCm ? this.value : (this.value / 30.48).toFixed(1);
        });

        // Unit toggle
        cmBtn.addEventListener('click', function() {
            if (!isCm) {
                isCm = true;
                cmBtn.classList.add('active');
                feetBtn.classList.remove('active');
                heightUnit.textContent = 'cm';
                heightInput.value = (parseFloat(heightInput.value) * 30.48).toFixed(0);
                heightSlider.max = 250;
            }
        });

        feetBtn.addEventListener('click', function() {
            if (isCm) {
                isCm = false;
                feetBtn.classList.add('active');
                cmBtn.classList.remove('active');
                heightUnit.textContent = 'ft';
                heightInput.value = (parseFloat(heightInput.value) / 30.48).toFixed(1);
                heightSlider.max = 8;
            }
        });

        // Calculate BMI and move arrow
        calculateBtn.addEventListener('click', function() {
            const weight = parseFloat(weightInput.value);
            let height = parseFloat(heightInput.value);
            
            // Convert height to meters
            if (isCm) {
                height = height / 100; // cm to m
            } else {
                height = height * 0.3048; // feet to m
            }
            
            if (weight <= 0 || height <= 0) {
                resultDiv.textContent = 'Please enter valid values';
                return;
            }
            
            const bmi = weight / (height * height);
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

            resultDiv.innerHTML = `Your BMI: <span class="bmi-value">${bmi.toFixed(2)}</span> <br> Category: <span class="bmi-category">${category}</span>`;
            
            // Move the arrow based on BMI
            let rotation;
            if (bmi < 18.5) {
                // Underweight: 180° to 135°
                rotation = -190 + (bmi / 18.5) * 45;
            } else if (bmi < 25) {
                // Normal: 135° to 90°
                rotation = -135 + ((bmi - 18.5) / 6.5) * 45;
            } else if (bmi < 30) {
                // Overweight: 90° to 45°
                rotation = -90 + ((bmi - 25) / 5) * 45;
            } else {
                // Obese: 45° to 0°
                rotation = -45 + Math.min(((bmi - 30) / 10) * 45, 45);
            }

            gaugeArrow.style.transform = `rotate(${rotation}deg)`;


        });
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