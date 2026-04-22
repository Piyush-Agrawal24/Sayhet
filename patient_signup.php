<?php
include 'config.php'; // Import database connection

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = ""; // Variable to store messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['first_name'], $_POST['last_name'], $_POST['dob'], $_POST['mobile'], $_POST['sex'], $_POST['blood_group'], $_POST['city'], $_POST['email'], $_POST['password'])) {

        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $dob = $_POST['dob'];
        $mobile = trim($_POST['mobile']);
        $sex = $_POST['sex'];
        $blood_group = $_POST['blood_group'];
        $city = trim($_POST['city']);
        $email = trim($_POST['email']);
        $password = $_POST['password']; // Store raw password temporarily

        // Validate name (only letters and spaces)
        if (!preg_match("/^[a-zA-Z ]*$/", $first_name) || !preg_match("/^[a-zA-Z ]*$/", $last_name)) {
            $message = "Name can only contain letters and spaces!";
        }
        // Validate email
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email format!";
        }
        // Password Length Validation (At least 6 characters)
        elseif (strlen($password) < 6) {
            $message = "Password must be at least 6 characters long.";
        }
        // Mobile Number Validation (Exactly 10 digits)
        elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
            $message = "Invalid mobile number. Please enter a 10-digit number.";
        }
        else {
            // Hash the password after validation
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Check if email already exists in the database
            $check_email = $link->prepare("SELECT email FROM users WHERE email = ?");
            $check_email->bind_param("s", $email);
            $check_email->execute();
            $check_email->store_result();

            if ($check_email->num_rows > 0) {
                $message = "Email already exists. Please use a different email.";
            } else {
                $check_email->close();

                // Insert data into the database
                $stmt = $link->prepare("INSERT INTO users (first_name, last_name, dob, mobile, sex, blood_group, city, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssssss", $first_name, $last_name, $dob, $mobile, $sex, $blood_group, $city, $email, $hashed_password);

                if ($stmt->execute()) {
                    // If successful, display success message and redirect to login page
                    echo "<p>Signup successful! Redirecting to login...</p>";
                    header("Refresh: 3; url=patient_login.php"); // Redirect to login page after 3 seconds
                    exit;

                } else {
                    $message = "Error: " . $stmt->error;
                }

                $stmt->close();
            }
        }
    } else {
        $message = "Please fill in all required fields.";
    }
}
$link->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Page</title>
    <link
        href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Helvetica, Arial, sans-serif;
        }

        body {
           margin: 0;
            padding-top: 35px;
            font-family: Helvetica, Arial, sans-serif;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
             background: #eaf7ff;
        }

        .container {
            background-color: white;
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
            background: #7DD1CF;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 15px;
            color: white;
            font-weight: bold;
        }

        .btn:hover {
            background: #7DD1CF;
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
            <a href="#">Doctors</a>
            <a href="#">Hospitals</a>
            <a href="#">About Us</a>
            <a href="patient_login.php">
                <button>Login</button>
            </a>
        </nav>
    </header>

    <nav class="mobile-menu">
        <a href="index.php">Home</a>
        <a href="#">Doctors</a>
        <a href="#">Hospitals</a>
        <a href="#">About Us</a>
        <a href="patient_login.php">
            <button>Login</button>
        </a>
    </nav>

    <div class="container">
        <?php if ($message != ""): ?>
            <div id="message-box" class="message-box"><?php echo $message; ?></div>
        <?php endif; ?>

        <h2>Signup With <span>Sayhet.</span></h2>
        <form action="patient_signup" method="POST">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" placeholder="First Name" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" placeholder="Last Name" required>
            </div>
            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" required>
            </div>
            <div class="form-group">
                <label>Mobile No.</label>
                <input type="tel" name="mobile" required>
            </div>
            <div class="form-group">
                <label>Sex</label>
                <select name="sex" required>
                    <option value="">Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label>Blood Group</label>
                <select name="blood_group" required>
                    <option value="">Blood type</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                </select>
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" placeholder="City name" required>
            </div>
            <div class="form-group">
                <label>Email ID</label>
                <input type="email" name="email" placeholder="abc123@email.com" required>
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" placeholder="Create a password" required>
            </div>
            <div class="terms">
                <input type="checkbox" name="terms" required> I agree to Terms of Use & Privacy Policy.
                <br>
                <p class="forgot-password">Already Have an Account? <a href="patient_login.php">click here</a></p>
            </div>
            <button class="btn" type="submit">Save & Create</button>

        </form>
    </div>

    <script>
        function toggleMenu() {
            document.querySelector(".mobile-menu").classList.toggle("active");
            document.querySelector(".hamburger").classList.toggle("active");
        }

        setTimeout(function() {
            var messageBox = document.getElementById("message-box");
            if (messageBox) {
                messageBox.style.display = "none";
            }
        }, 3000);
    </script>
</body>
</html>
