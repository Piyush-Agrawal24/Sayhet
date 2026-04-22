<?php
session_start();
include 'config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $link->real_escape_string($_POST['email']);

    if (isset($_POST['send_otp'])) {
        // Check if user exists
        $stmt = $link->prepare("SELECT email FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $error = "User does not exist!";
        } else {
            // Generate OTP
            $otp = rand(100000, 999999);
            $_SESSION['otp'] = $otp;
            $_SESSION['otp_email'] = $email;
            $_SESSION['otp_time'] = time(); // Store timestamp

            // Send OTP via email
            $mail = new PHPMailer;
            $mail->isSMTP();
            $mail->Host = 'smtp.hostinger.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'auth@sayhet.com';
            $mail->Password = 'auth@Sayhet2025';
            $mail->SMTPSecure = 'tls';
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

            if (!$mail->send()) {
                $error = "Failed to send OTP. Try again.";
            } else {
                $success = "OTP sent successfully to your email.";
            }
        }
        $stmt->close();
    }

    if (isset($_POST['login'])) {
        $password = $_POST['password'];
        $remember = isset($_POST['remember']);

        // Fetch user from database
        $stmt = $link->prepare("SELECT email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['loggedin'] = true;
                $_SESSION['email'] = $user['email'];

                // Set Remember Me token
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    $stmt = $link->prepare("UPDATE users SET remember_me_token = ? WHERE email = ?");
                    $stmt->bind_param("ss", $token, $email);
                    $stmt->execute();
                    setcookie("remember_me", $token, time() + (30 * 24 * 60 * 60), "/", "", false, true);
                }

                header("Location: patient_dashboard.php");
                exit();
            } else {
                $error = "Incorrect password. Please try again.";
            }
        } else {
            $error = "User does not exist!";
        }
        $stmt->close();
    }

    if (isset($_POST['login_otp'])) {
        $otp_entered = $_POST['otp'];

        // Validate OTP
        if (isset($_SESSION['otp']) && $_SESSION['otp_email'] == $email) {
            if ($_SESSION['otp'] == $otp_entered) {
                if ((time() - $_SESSION['otp_time']) > 300) { // OTP expires in 5 minutes
                    $error = "OTP expired. Please request a new one.";
                } else {
                    $_SESSION['loggedin'] = true;
                    $_SESSION['email'] = $email;

                    // Set Remember Me token if checked
                    if (isset($_POST['remember'])) {
                        $token = bin2hex(random_bytes(32));
                        $stmt = $link->prepare("UPDATE users SET remember_me_token = ? WHERE email = ?");
                        $stmt->bind_param("ss", $token, $email);
                        $stmt->execute();
                    }

                    // Clear OTP session
                    unset($_SESSION['otp']);
                    unset($_SESSION['otp_email']);
                    unset($_SESSION['otp_time']);

                    header("Location: patient_dashboard.php");
                    exit();
                }
            } else {
                $error = "Invalid OTP.";
            }
        } else {
            $error = "No OTP found. Please request a new one.";
        }
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link
        href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap"
        rel="stylesheet">
</head>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Helvetica, Arial, sans-serif;
    }
    
    body {
        background: #eaf7ff;
        text-align: center;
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
    
    .button {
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
    }
    
    /* LOGIN FORM */
   .login-container {
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    width: 100%;
    max-width: 400px; /* Adjust width for better appearance */
    padding: 20px;
}

.login-box {
    background: white;
    padding: 30px;
    border-radius: 12px;
    text-align: left;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    width: 100%;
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
    
    input[type="email"], input[type="password"],input[type="text"] {
        width: 100%;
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
    
    .login-btn {
        background: #7DD1CF;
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
            <a href="#">Doctors</a>
            <a href="#">Hospitals</a>
            <a href="#">About Us</a>
            <a href="patient_signup.php">
                <button>Signup</button>
            </a>
        </nav>
    </header>

    <nav class="mobile-menu">
        <a href="index.php">Home</a>
        <a href="#">Doctors</a>
        <a href="#">Hospitals</a>
        <a href="#">About Us</a>
        <a href="patient_signup.php">
            <button>Signup</button>
        </a>
    </nav>

        <div class="login-container">
            <div class="login-box">
                <h2>Welcome Back to <span class="highlight">SAYHET</span></h2>
                <div class="login-content">
                    <?php if (!empty($error)) { 
                        echo "<p id='error-message' style='color: red;'>$error</p>"; 
                    } ?>
                    <?php if (!empty($success)) { 
                        echo "<p id='success-message' style='color: green;'>$success</p>"; 
                    } ?>
                    <h3>Login into your account.</h3>
        
                    <form method="POST" action="">
    <label>Email id</label>
    <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
    
    <div id="otp-login">
        <button type="submit" name="send_otp">Send OTP</button>
        <label>Enter OTP</label>
        <input type="text" name="otp">
        <br>
         <br>
        <button class="button" type="submit" name="login_otp">Login with OTP</button>
        <label class="checkbox">
                        <input type="checkbox" name="remember"> Remember Me
                    </label>
    </div>

    <div id="password-login" style="display: none;">
        <label>Password</label>
        <input type="password" name="password">
        <br>
         <br>
        <button  class="button" type="submit" name="login">Login with Password</button>
        <label class="checkbox">
                        <input type="checkbox" name="remember1"> Remember Me
                    </label>
    </div>
    
    <p>
        <a href="#" id="toggle-login">Login with Password</a>
    </p>
</form>

<script>
document.getElementById('toggle-login').addEventListener('click', function(event) {
    event.preventDefault();
    var otpLogin = document.getElementById('otp-login');
    var passwordLogin = document.getElementById('password-login');
    var toggleText = document.getElementById('toggle-login');

    if (otpLogin.style.display === "none") {
        otpLogin.style.display = "block";
        passwordLogin.style.display = "none";
        toggleText.textContent = "Login with Password";
    } else {
        otpLogin.style.display = "none";
        passwordLogin.style.display = "block";
        toggleText.textContent = "Login with OTP";
    }
});
</script>

                </div>
            </div>
        </div>


    <script>
    function toggleMenu() {
        document.querySelector(".mobile-menu").classList.toggle("active");
        document.querySelector(".hamburger").classList.toggle("active");
    }

    window.onload = function () {
        // Check if the error message exists
        var errorMessage = document.getElementById('error-message');
        if (errorMessage) {
            setTimeout(function () {
                errorMessage.style.display = 'none';
            }, 15000);
        }

        // Detect Android and set 'Remember Me' checked by default
        if (/Android/i.test(navigator.userAgent)) {
            document.querySelector("input[name='remember']").checked = true;
        }
        
        // Detect Android and set 'Remember Me' checked by default
        if (/Android/i.test(navigator.userAgent)) {
            document.querySelector("input[name='remember1']").checked = true;
        }
    }
</script>


</body>
</html>
