<?php
session_start();
include 'config.php'; // Include your DB connection

error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['errors'])) {
    $_SESSION['errors'] = [];
}
if (!isset($_SESSION['success'])) {
    $_SESSION['success'] = '';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['errors'] = [];
    $_SESSION['success'] = '';

    if (isset($_POST['send_otp'])) {
        $email = trim($_POST['email']);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['errors'][] = "Invalid email format.";
        } else {
            // Check if email exists in database
            $stmt = $link->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $otp = rand(100000, 999999);
                $_SESSION['otp'] = $otp;
                $_SESSION['email'] = $email;

                // Send OTP via email
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.hostinger.com'; // Set your SMTP host
                    $mail->SMTPAuth = true;
                    $mail->Username = 'auth@sayhet.com';
                    $mail->Password = 'auth@Sayhet2025';
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;

                    $mail->setFrom('auth@sayhet.com', 'Sayhet');
                    $mail->addAddress($email);
                    $mail->isHTML(true);
                    $mail->Subject = 'Account Deletion OTP';
                    $mail->Body = "
                    <div style='font-family: Arial, sans-serif; text-align: center; padding: 20px;'>
                        <img src='https://sayhet.com/media/logo.png' alt='SAYHET Logo' style='width: 150px; margin-bottom: 20px;'>
                        <h2 style='color: #333;'>Leaving Sayhet :(</h2>
                        <p style='font-size: 16px; color: #555;'>Your One-Time Password (OTP) for Email Verification  is:</p>
                        <h1 style='color: #2c3e50; background: #f4f4f4; display: inline-block; padding: 10px 20px; border-radius: 5px;'>$otp</h1>
                        <p style='font-size: 14px; color: #777; margin-top: 20px;'>This OTP is valid for a limited time. Do not share it with anyone.</p>
                        <hr style='margin: 20px 0; border: 1px solid #ddd;'>
                        <p style='font-size: 12px; color: #888;'>If you did not request this OTP, please ignore this email or contact support.</p>
                        <p style='font-size: 12px; color: #888;'>© " . date('Y') . " SAYHET. All rights reserved.</p>
                    </div>
                ";
                
                // Optional: Plain Text Alternative (for email clients that don't support HTML)
                $mail->AltBody = "Your OTP for Verification  is: $otp. Please do not share it with anyone.";
                    $mail->send();

                    $_SESSION['success'] = "OTP sent to your email.";
                } catch (Exception $e) {
                    $_SESSION['errors'][] = "OTP sending failed: " . $mail->ErrorInfo;
                }
            } else {
                $_SESSION['errors'][] = "Email not found, user does not exists.";
            }
        }
    }

    if (isset($_POST['verify_otp'])) {
        if ($_POST['otp'] == $_SESSION['otp']) {
            $_SESSION['otp_verified'] = true;
            $_SESSION['success'] = "OTP Verified. You can now delete your account.";
        } else {
            $_SESSION['errors'][] = "Invalid OTP.";
        }
    }

    if (isset($_POST['delete_account'])) {
    if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
        $_SESSION['errors'][] = "Please verify your Email first before deleting your account.";
    } else {
        $email = $_SESSION['email'];

        $stmt = $link->prepare("DELETE FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);

        if ($stmt->execute()) {
            session_destroy();
            $_SESSION['success'] = "Account deleted successfully.";
            header("Location: delete_user_account.php");
            sleep(10); // Wait for 10 seconds
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['errors'][] = "Error deleting account.";
        }
    }
}


    header("Location: delete_user_account"); // Redirect to clear POST data
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sayhet - Delete Account</title>
    <link rel="icon" href="media/logo.png" type="image/x-icon">
    <link
        href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap"
        rel="stylesheet">
        <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=SF+Pro+Display:wght@300;400;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'SF Pro Display', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f5f5f7;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            width: 400px;
            border-radius: 12px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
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
            color: black;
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

        button {
            background: rgb(0, 0, 0);
            color: rgb(255, 255, 255);
            border: none;
            padding: 10px 20px;
            border-radius: 24px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-right: 10px;
        }

        /* Button Animations */
        .nav button:hover {
            transform: scale(1.05);
            background: rgb(30, 30, 30);
        }

        .nav button:active {
            transform: scale(0.95);
        }
        

        h2 {
            font-weight: 600;
            margin-bottom: 20px;
            color: #1d1d1f;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
            display: none;
        }

        .error {
            background: #ff3b30;
            color: #fff;
            display: block;
        }

        .success {
            background: #28a745;
            color: #fff;
            display: block;
        }

        form {
            margin-bottom: 15px;
        }

        label {
            display: block;
            text-align: left;
            font-weight: 400;
            margin-bottom: 5px;
            color: #6e6e73;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d2d2d7;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #0071e3;
            box-shadow: 0px 0px 5px rgba(0, 113, 227, 0.3);
        }

        input[disabled] {
            background: #e5e5ea;
            color: #a1a1a6;
            cursor: not-allowed;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #0071e3;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        

        .delete-btn {
            background: #ff3b30;
            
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
            <a href="doctor_login.php">Doctors</a>
            <a href="hospital_login.php">Hospitals</a>
            <a href="#">Contact US</a>
            
        </nav>
    </header>
    
    <div class="container">
        <h2>Delete Your Account</h2>

        <!-- Error & Success Messages -->
        <?php if (!empty($_SESSION['errors'])): ?>
            <div class="alert error">
                <?php foreach ($_SESSION['errors'] as $error) echo "$error<br>"; ?>
            </div>
            <?php $_SESSION['errors'] = []; // Clear errors ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert success"><?php echo $_SESSION['success']; ?></div>
            <?php $_SESSION['success'] = ''; // Clear success message ?>
        <?php endif; ?>

        <form method="post">
            <label>Email:</label>
            <input type="email" name="email" id="email" value="<?= $_SESSION['email'] ?? '' ?>" required <?= isset($_SESSION['otp_verified']) ? 'disabled' : '' ?>>
            <button style="margin-top:5px;" type="submit" name="send_otp">Send OTP</button>
        </form>

        <form method="post">
            <label>Enter OTP:</label>
            <input type="text" name="otp" required>
            <button style="margin-top:5px;" type="submit" name="verify_otp">Verify OTP</button>
        </form>

<!-- Delete Button (Initially Hidden) -->
<form method="post" id="deleteForm" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
    <button type="submit" name="delete_account" id="delete-btn" class="delete-btn" style="display: Hidden;">
        Delete Account
    </button>
</form>

<script>
    function verifyOTP() {
        if (confirm("OTP Verified. Are you sure you want to delete your account? This action cannot be undone.")) {
            document.getElementById("email").disabled = true; // Disable email input
            document.getElementById("delete-btn").style.display = "block"; // Show delete button
            document.getElementById("deleteForm").submit(); // Auto-submit form
        } else {
            alert("Account deletion cancelled.");
        }
    }
</script>









    
    

<script>
   window.addEventListener("beforeunload", function () {
    sessionStorage.clear();
});

</script>

</body>
</html>
