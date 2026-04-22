<?php
include 'config.php'; // Database connection

error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($message)) {
        // Sanitize and validate inputs
        $hospital_name = htmlspecialchars(trim($_POST['hospital_name']));
        $location = htmlspecialchars(trim($_POST['location']));
        $city = htmlspecialchars(trim($_POST['city']));
        $district = htmlspecialchars(trim($_POST['district']));
        $state = htmlspecialchars(trim($_POST['state']));
        $phone = $_POST['phone'];
        $timings = json_encode($_POST['timings']); // Convert timings array to JSON
        $facilities = implode(", ", $_POST['facilities']); // Convert array to comma-separated string
        $pharmacy_available = isset($_POST['pharmacy_available']) ? 1 : 0;
        $staff_count = $_POST['staff_count'];
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];

        // Input Validations
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email format!";
        } elseif (strlen($password) < 8 || !preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password) || !preg_match("/[\W]/", $password)) {
            $message = "Password must be at least 8 characters long and contain at least one uppercase letter, one number, and one special character.";
        } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
            $message = "Invalid mobile number. Please enter a 10-digit number.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Check if email alraedy exists
            $check_query = $link->prepare("SELECT email FROM hospitals WHERE email = ?");
            if ($check_query) {
                $check_query->bind_param("s", $email);
                $check_query->execute();
                $check_query->store_result();

                if ($check_query->num_rows > 0) {
                    $message = "Hospital with this Email already exists.";
                } else {
                    $check_query->close();

                    // Insert new doctor record
                    $stmt = $link->prepare("INSERT INTO hospitals (hospital_name, location, city, district, state, phone, timings, facilities, pharmacy_available, staff_count, email, password) 
                                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                    if ($stmt) {
                        $stmt->bind_param("ssssssssssss", $hospital_name, $location, $city, $district, $state, $phone, $timings, $facilities, $pharmacy_available, $staff_count, $email, $hashed_password);

                        if ($stmt->execute()) {
                            echo "<p>Signup successful! Redirecting to login...</p>";
                            echo "<script>setTimeout(function(){ window.location.href='hospital_login.php'; }, 3000);</script>";
                            exit;
                        } else {
                            $message = "Error: " . $stmt->error;
                        }

                        $stmt->close();
                    } else {
                        $message = "Database error: Unable to prepare statement.";
                    }
                }
            } 
        }
    }
}

$link->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Signup - Sayhet</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Helvetica, Arial, sans-serif;
        }

        body {
           margin: 0;
            padding-top: 20px;
            font-family: Helvetica, Arial, sans-serif;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .container {
            background-color: rgb(227, 253, 253);
            max-width: 100%;
            margin: 50px ;
            padding: 30px;
            margin-top: 80px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        /* Header */
        .header {
            background-color: rgb(227, 253, 253);
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-sizing: border-box;
        }

        .logo {
            font-family: 'EB Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            color: rgb(0, 0, 0);
        }

        /* Navigation */
        .nav {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav a {
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            color: rgb(0, 0, 0);
            text-decoration: none;
            transition: color 0.3s ease-in-out;
        }

        .nav a:hover {
            color: red;
        }

        .nav button {
            background: rgb(0, 0, 0);
            color: rgb(255, 255, 255);
            border: none;
            padding: 10px 20px;
            border-radius: 24px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        button {
            background: rgb(0, 0, 0);
            color: rgb(255, 255, 255);
            border: none;
            padding: 10px 20px;
            border-radius: 24px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        

        /* Button Animations */
        .nav button:hover {
            transform: scale(1.05);
            background: rgb(30, 30, 30);
        }

        .nav button:active {
            transform: scale(0.95);
        }

        /* Hamburger Menu */
        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            z-index: 1100;
        }

        .hamburger div {
            width: 30px;
            height: 3px;
            background-color: black;
            margin: 5px 0;
            transition: all 0.3s ease-in-out;
        }

        /* Hamburger Animation */
        .hamburger.active div:nth-child(1) {
            transform: translateY(8px) rotate(45deg);
        }

        .hamburger.active div:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active div:nth-child(3) {
            transform: translateY(-8px) rotate(-45deg);
        }

        /* Mobile Navigation */
        .mobile-menu {
            position: fixed;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background-color: white;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            transition: left 0.3s ease-in-out;
            z-index: 1000;
        }

        .mobile-menu.active {
            left: 0;
        }

        .mobile-menu a,
        .mobile-menu button {
            font-size: 1.5rem;
            text-decoration: none;
            color: black;
            font-weight: 500;
        }

        .mobile-menu button {
            background: black;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 24px;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        .mobile-menu button:hover {
            transform: scale(1.05);
        }

        .mobile-menu button:active {
            transform: scale(0.95);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav {
                display: none;
            }

            .hamburger {
                display: flex;
            }
            .hero h1 {
            font-size: 2rem;
            }
            
            .hero p {
            font-size: 1rem;
            }
            
            .features .feature {
            flex: 1 1 100%;
            }
            button {
            background: rgb(0, 0, 0);
            color: rgb(255, 255, 255);
            border: none;
            padding: 10px 20px;
            border-radius: 24px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
            }
        }

        h2 {
            font-size: 24px;
            font-weight: bold;
            color: navy;
        }

        h2 span {
            color: red;
            font-style: italic;
        }

        -color: #fff;
            padding: 15px;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-family: 'EB Garamond', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: black;
        }

        .form-group {
            width: 100%;
            margin: 10px 0;
            text-align: left;
        }

        .form-group label {
            font-size: 14px;
            font-weight: bold;
            color: black;
            display: block;
            margin-bottom: 5px;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .terms {
            margin-top: 10px;
            text-align: left;
            font-size: 14px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            background-color: #ff6b6b;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 15px;
            color: white;
            font-weight: bold;
        }

        .btn:hover {
            background-color: #ff4c4c;
        }

        @media (max-width: 768px) {
            .container {
                margin: 60px auto;
                padding: 15px;
                width: 90%;
            }

            
        }

        .message-box {
            text-align: center;
            color: white;
            background-color: red;
            padding: 10px;
            margin: 10px auto;
            width: 50%;
            border-radius: 5px;
            display: <?php echo ($message != "") ? 'block' : 'none'; ?>;
        }
    </style>
</head>
<body>

    <header class="header">
        <div class="logo">SAYHET</div>
        <div class="hamburger" onclick="toggleMenu()">
            <div></div>
            <div></div>
            <div></div>
        </div>
        <nav class="nav">
            <a href="index.php">Home</a>
            <a href="hospital_login.php">
                <button>Login</button>
            </a>
        </nav>
    </header>

    <nav class="mobile-menu">
        <a href="index.html">Home</a>
        <a href="hospital_login.php">
            <button>Login</button>
        </a>
    </nav>

    <div class="container">
        <?php if ($message != ""): ?>
            <div id="message-box" class="message-box"><?php echo $message; ?></div>
        <?php endif; ?>

        <h2>Create A New<span>Account</span></h2>
        
        <form action="hospital_signup" method="POST">
            <div class="form-group">
                <label>Hospital Name</label>
                <input type="text" name="hospital_name" placeholder="Hospital Name">
            </div>
            
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" placeholder="Location">
            </div>
            
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" placeholder="City">
            </div>
            
            <div class="form-group">
                <label>District</label>
                <input type="text" name="district" placeholder="District">
            </div>
            
            <div class="form-group">
                <label>State</label>
                <input type="text" name="state" placeholder="State">
            </div>
            
            <div class="form-group">
                <label>Phone No.</label>
                <input type="tel" name="phone">
            </div>
            
            <div class="form-group">
                <label>Hospital Timings (Week-wise):</label>
                <textarea name="timings[Monday]" placeholder="Monday Timings (e.g., 9 AM - 5 PM)"></textarea>
                <textarea name="timings[Tuesday]" placeholder="Tuesday Timings"></textarea>
                <textarea name="timings[Wednesday]" placeholder="Wednesday Timings"></textarea>
                <textarea name="timings[Thursday]" placeholder="Thursday Timings"></textarea>
                <textarea name="timings[Friday]" placeholder="Friday Timings"></textarea>
                <textarea name="timings[Saturday]" placeholder="Saturday Timings"></textarea>
                <textarea name="timings[Sunday]" placeholder="Sunday Timings"></textarea>
            </div>
            
            <div class="form-group">
                <label>Facilities Available:</label>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="facilities[]" value="X-ray"> X-ray</label>
                    <label><input type="checkbox" name="facilities[]" value="MRI"> MRI</label>
                    <label><input type="checkbox" name="facilities[]" value="CT Scan"> CT Scan</label>
                    <label><input type="checkbox" name="facilities[]" value="Ultrasound"> Ultrasound</label>
                    <label><input type="checkbox" name="facilities[]" value="Blood Test"> Blood Test</label>
                </div>
            </div>
        
            <div class="form-group">
                <label>Staff Count</label>
                <input type="number" name="staff_count" placeholder="Number of Staff" min="1">
            </div>
            
            <div class="form-group">
                <label>Pharmacy Available</label>
                <input type="checkbox" name="pharmacy">
            </div>
            
            <div class="form-group">
                <label>Email ID</label>
                <input type="email" name="email" placeholder="abc123@email.com" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create a password" required>
            </div>
            
            <button class="btn" type="submit">Register Hospital</button>

        </form>
    </div>

    <script>
    function toggleMenu() {
        document.querySelector(".mobile-menu").classList.toggle("active");
        document.querySelector(".hamburger").classList.toggle("active");
    }

    // Remove the message box after 3 seconds
    setTimeout(function() {
        var messageBox = document.getElementById("message-box");
        if (messageBox) {
            messageBox.remove(); // Completely removes the element from the DOM
        }
    }, 3000);
</script>

</body>
</html>
