<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php'; // Ensure this file connects to the database properly
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$error = ''; // Initialize error message

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['send_otp'])) {
        $email = $link->real_escape_string($_POST['email']);
        
        $stmt = $link->prepare("SELECT * FROM doctors WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $otp = rand(100000, 999999); // Generate 6-digit OTP
            $_SESSION['otp'] = $otp;
            $_SESSION['otp_email'] = $email;

            // Send OTP via email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.hostinger.com'; // Set your SMTP server
                $mail->SMTPAuth = true;
                $mail->Username = 'auth@sayhet.com';
                $mail->Password = 'auth@Sayhet2025';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                
                $mail->setFrom('auth@sayhet.com', 'SAYHET');
                $mail->addAddress($email);
                $mail->Subject = 'Your OTP for Login';
                
                // HTML Email Body
                $mail->isHTML(true);
                $mail->Body = "
                    <div style='font-family: Arial, sans-serif; text-align: center; padding: 20px;'>
                        <img src='https://sayhet.com/media/logo.png' alt='SAYHET Logo' style='width: 150px; margin-bottom: 20px;'>
                        <h2 style='color: #333;'>Login to SAYHET</h2>
                        <p style='font-size: 16px; color: #555;'>Your One-Time Password (OTP) for login is:</p>
                        <h1 style='color: #2c3e50; background: #f4f4f4; display: inline-block; padding: 10px 20px; border-radius: 5px;'>$otp</h1>
                        <p style='font-size: 14px; color: #777; margin-top: 20px;'>This OTP is valid for a limited time. Do not share it with anyone.</p>
                        <hr style='margin: 20px 0; border: 1px solid #ddd;'>
                        <p style='font-size: 12px; color: #888;'>If you did not request this OTP, please ignore this email or contact support.</p>
                        <p style='font-size: 12px; color: #888;'>© " . date('Y') . " SAYHET. All rights reserved.</p>
                    </div>
                ";
                
                // Optional: Plain Text Alternative (for email clients that don't support HTML)
                $mail->AltBody = "Your OTP for login is: $otp. Please do not share it with anyone.";


                
                if ($mail->send()) {
                    $success = "OTP has been sent to your email.";
                } else {
                    $error = "Failed to send OTP. Please try again.";
                }
            } catch (Exception $e) {
                $error = "Mail error: " . $mail->ErrorInfo;
            }
        } else {
            $error = "User does not exist!";
        }
        $stmt->close();
    }
    elseif (isset($_POST['login_otp'])) {
        $email = $_POST['email'];
        $otp = $_POST['otp'];

        if (isset($_SESSION['otp']) && $_SESSION['otp'] == $otp && $_SESSION['otp_email'] == $email) {
            $_SESSION['loggedin'] = true;
            $_SESSION['email'] = $email;
            header("Location: doctor_dashboard.php");
            exit();
        } else {
            $error = "Invalid OTP.";
        }
    }
    elseif (isset($_POST['login_password'])) {
        $email = $link->real_escape_string($_POST['email']);
        $password = $_POST['password'];

        $stmt = $link->prepare("SELECT * FROM doctors WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $doctor = $result->fetch_assoc();
            if (password_verify($password, $doctor['password'])) {
                $_SESSION['loggedin'] = true;
                $_SESSION['email'] = $doctor['email'];
                header("Location: doctor_dashboard.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User does not exist!";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sayhet - Doctor Login</title>
    <link rel="icon" href="media/logo.png" type="image/x-icon">
     <link
        href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap"
        rel="stylesheet">
        <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<style>
   
    
    /* Base Styles */
        body {
            margin: 0;
            padding: 0;
            font-family: Helvetica, Arial, sans-serif;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
            background-color: 		#f0f8ff;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            box-sizing: border-box;
        }

        /* Header */
        .header {
            background-color: 		#f0f8ff;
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
            color: black;
        }

        .nav a {
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            color: black;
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

        

        /* Button Animations */
        .nav button:hover {
            transform: scale(1.05);
            background: rgb(30, 30, 30);
        }

        .nav button:active {
            transform: scale(0.95);
        }
    
    .button {
        background: rgb(0, 0, 0);
        color: rgb(255, 255, 255);
        border: none;
        padding: 10px 20px;
        border-radius: 24px;
        cursor: pointer;
        font-size: 1rem;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .button-otp {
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
    
    .signup-btn {
        background: black;
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 24px;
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
        
    }
    
    /* LOGIN FORM */
   .login-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

    
    .login-box {
        background: white;
        padding: 30px;
        border-radius: 12px;
        width: 350px;
        text-align: left;
    }
    
    .login-box h2 {
        font-size: 22px;
        font-weight: bold;
    }
    
    .highlight {
        color: red;
        font-style: italic;
    }
    
    .login-content {
        margin-top: 10px;
        padding: 20px;

    }
    
    .login-content h3 {
        font-size: 18px;
        font-weight: bold;
    }
    
    label {
        display: block;
        margin: 10px 0 5px;
    }
    
    input[type="email"], input[type="password"], input[type="text"] {
       width: 93%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    
    .forgot-password {
        font-size: 14px;
        margin-top: 5px;
    }
    
    .forgot-password a {
        color: blue;
        text-decoration: none;
    }
    
    .checkbox {
        display: flex;
        align-items: center;
        margin-top: 10px;
    }
    
    .checkbox input {
        margin-right: 5px;
    }
    
    .login-btn1 {
        background: black;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 24px;
        cursor: pointer;
        font-size: 1rem;
        transition: all 0.3s ease;
        display: block;
        margin: 20px auto 0;
        width: 100%;
    }
    
    .login-btn:hover {
        transform: scale(1.05);
        background: rgb(30, 30, 30);
    }
    
    .login-btn:active {
        transform: scale(0.95);
    }
</style>

<body>
    <header>
        <header class="header">
        <div class="logo">SAYHET</div>
        <div class="hamburger" onclick="toggleMenu()">
            <div></div>
            <div></div>
            <div></div>
        </div>
        <nav class="nav">
            <a href="index.php">Home</a>
            <a href="hospital_login">Hospitals</a>
            <a href="index">Contact US</a>
           
            
        </nav>
    </header>

    <nav class="mobile-menu">
        <a href="index.php">Home</a>
        <a href="#">Hospitals</a>
        
        
    </nav>

    
    <div class="login-container">
        <div class="login-box">
    <h2 style="margin-left:25px;" >Hello <span class="highlight">Doctors</span></h2>
    <?php if (!empty($error)) { echo "<p style='color: red; margin-left:25px; '>$error</p>"; } ?>
    

    <div id="otp-section" class="login-content">
        <form method="POST" action="">
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
            <button type="submit" name="send_otp">Send OTP</button>
            <?php if (!empty($success)) { echo "<p style='color: green;  '>$success</p>"; } ?>
        </form>
        <form method="POST" action="">
            <label>OTP:</label>
            <input type="text" name="otp" class="input-field"   required>
            <input type="hidden" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
            <br>
            <br>
            <button  class="button" type="submit" name="login_otp">Login with OTP</button>
        </form>
    </div>

    <div id="password-section" style="display:none;" class="login-content" >
        <form method="POST" action="">
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <br>
            <br>
            <button class="button"  type="submit" name="login_password">Login with Password</button>
        </form>
    </div>

    <a href="javascript:void(0);"  style="margin-left:25px;" onclick="toggleLogin()">Login With Password</a>

    </div>
    </div>

    <script>
        function toggleLogin() {
            let otpSection = document.getElementById("otp-section");
            let passwordSection = document.getElementById("password-section");
            
            if (otpSection.style.display === "none") {
                otpSection.style.display = "block";
                passwordSection.style.display = "none";
            } else {
                otpSection.style.display = "none";
                passwordSection.style.display = "block";
            }
        }
    </script>
</body>
</html>
