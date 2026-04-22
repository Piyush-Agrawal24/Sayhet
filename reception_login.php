<?php
session_start();
include 'config.php'; // Ensure proper database connection

$error = ''; // Initialize error message

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $link->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Validate receptionist credentials from hospital_staff table
    $stmt = $link->prepare("SELECT * FROM hospital_staff WHERE email = ? AND role = 'Receptionist'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If user is found
    if ($result->num_rows > 0) {
        $receptionist = $result->fetch_assoc();

        if ($password === $receptionist['password']) { // Password stored as plaintext
            // Store session data
            $_SESSION['loggedin'] = true;
            $_SESSION['email'] = $receptionist['email'];
            $_SESSION['role'] = $receptionist['role'];
            $_SESSION['staff_id'] = $receptionist['id'];

            // Redirect to Receptionist dashboard
            header("Location: receptionist_dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User does not exist or is not a Receptionist!";
    }

    $stmt->close();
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
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

</head>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Helvetica, Arial, sans-serif;
    }
    
    body {
            margin: 0;
            padding: 0;
            font-family: Helvetica, Arial, sans-serif;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
           background-color: rgb(227, 253, 253);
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
            border-bottom-left-radius: 25px;
            border-bottom-right-radius: 25px;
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
    
    input[type="email"], input[type="password"] {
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
            <a href="hospital_login.php">Admin</a>
        </nav>
    </header>

    <nav class="mobile-menu">
        <a href="index.php">Home</a>
        <a href="#">Hospitals</a>
        
        
    </nav>

    
    <div class="login-container">
        <div class="login-box">
            <h2>Hello</h2>
            <div class="login-content">
                <h3>Login into your account.</h3>

                <?php if (!empty($error)) { 
                    echo "<p id='error-message' style='color: red;'>$error</p>"; 
                } ?>

                <form method="POST" action="">
                    <label>Email id</label>
                    <input type="email" name="email" placeholder="Email address" required>
                    
                    <label>Password</label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <input type="password" name="password" id="passwordField" placeholder="Password" required 
                               style="flex: 1; padding-right: 40px;">
                        <button type="button" onclick="togglePassword()" 
                                style="position: absolute; right: 10px; background: black; border: none; cursor: pointer;">
                            <i id="toggleIcon" class="fa fa-eye"></i>
                        </button>
                    </div>

                    <p class="forgot-password">Forget password? <a href="reset_pw.html">click here</a></p>
                    
                    <label class="checkbox">
                        <input type="checkbox"> I agree to terms & conditions
                    </label>

                    <button type="submit" class="login-btn">➜ Login</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleMenu() {
            document.querySelector(".mobile-menu").classList.toggle("active");
            document.querySelector(".hamburger").classList.toggle("active");
        }
        // Wait for the page to load
        window.onload = function() {
            // Check if the error message exists
            var errorMessage = document.getElementById('error-message');
            
            if (errorMessage) {
                // Hide the error message after 3 seconds
                setTimeout(function() {
                    errorMessage.style.display = 'none';
                }, 3000); // 3000 milliseconds = 3 seconds
            }
        }
        
        function togglePassword() {
            let passwordField = document.getElementById("passwordField");
            let toggleIcon = document.getElementById("toggleIcon");
        
            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            }
        }

    </script>

</body>
</html>
