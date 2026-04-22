<?php
session_start();
include 'config.php'; // Ensure this file connects to the database properly

if (isset($_COOKIE['remember_me'])) {
    $token = $_COOKIE['remember_me'];

    $stmt = $link->prepare("SELECT * FROM users WHERE remember_me_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Auto-login the user
        $_SESSION['loggedin'] = true;
        $_SESSION['email'] = $user['email'];

        // Redirect to patient dashboard
        header("Location: patient_dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" href="media/logo.png" type="image/x-icon">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sayhet - Digitalize Your Medical Records</title>
    
    <link
        href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap"
        rel="stylesheet">
        <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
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

        /* Hero Section */
        .hero {
            padding: 80px 20px 50px;
            text-align: center;
        }

        .hero h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 4rem;
            font-weight: 600;
            color: rgb(0, 0, 0);
        }

        .hero em {
            color: red;
            font-style: normal;
        }

        .hero p {
            font-family: 'Poppins', sans-serif;
            font-size: 1.2rem;
            font-weight: 500;
        }

        /* Footer */
        footer {
    background: #f8f8f8;
    padding: 20px;
    border-radius: 10px;
    margin: 20px;
}

.footer-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    
}

.footer-section {
    
   
}

.footer-section h3 {
    font-size: 18px;
    margin-bottom: 10px;
    font-weight: bold;
}

.footer-section ul {
    list-style: none;
}



.footer-section ul li a {
    text-decoration: none;
    color: #000;
}

.footer-section ul li a:hover {
    text-decoration: underline;
}

.footer-section p {
    margin: 5px 0;
}

.social-icons a {
    font-size: 20px;
    margin-right: 10px;
    color: black;
    text-decoration: none;
}

.social-icons a:hover {
    color: #000;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .footer-container ul li{
        flex-direction: column;
        text-align: left;
        
        
        
    }
    
    .footer-section ul {
            list-style: disc;
    }


    .footer-container  {
        flex-direction: column;
        
        text-align: center;
        
    }
    .footer-section ul li a {
        text-align: center;
    }
    .social-icons a p {
        margin: 5px;
    }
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
            .hero a {
                display: block;
                width: fit-content;
                margin: 10px auto;
            }
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px; /* Added gap between images */
            padding: 10px;
        }

        .image-box {
            flex: 1 1 calc(50% - 20px); /* Adjusted width to accommodate gap */
            max-width: 600px;
        }

        .image-box img {
            width: 100%;
            height: 350px; /* Ensuring all images have the same height */
            object-fit: cover; /* Ensures uniform appearance without distortion */
            display: block;
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                align-items: center;
            }
            .image-box {
                flex: 1 1 100%; /* Full width on smaller screens */
            }
        }
        
        h1 {
    color: #002c5f;
    text-align: center;
}

h3 {
    text-align: center;
    font-weight: normal;
    color: #333;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    
}

.card {
    background-color: white;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.card img {
    max-width: 100%;
    border-radius: 10px;
    height: 150px;
    object-fit: cover;
}

.card h2 {
    font-size: 20px;
    margin: 10px 0;
    color: #333;
}

.card p {
    font-size: 14px;
    color: #555;
}

.card:hover {
    transform: translateY(-5px);
}
.vision-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    
    
    
    width: 100%;
    
    
}

.vision-content {
    flex: 1;
    padding-right: 20px;
}

.vision-content h2 {
    text-align: center;
    color: #0a2240;
}

.vision-content p {
    font-size: 16px;
    color: #333;
    line-height: 1.5;
}

.signature {
    text-align: center;
    font-weight: bold;
    margin-top: 10px;
}

.vision-image img {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}
/* Responsive Design */
@media (max-width: 768px) {
    .vision-container {
        flex-direction: column;
        text-align: center;
        padding: 15px;
        width: 100%; /* Ensure it fits within the screen */
        box-sizing: border-box; /* Prevents overflow caused by padding */
    }

    .vision-content {
        padding: 0 10px; /* Adds slight padding for readability */
        width: 100%;
    }
    
     .signature {
        text-align: center;
    }


    .vision-image img {
        width: 150px;
        height: 150px;
        margin-top: 10px;
    }
}
h2 {
    text-align: center;
    margin-bottom: 20px;
}

.form_container {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    max-width: 500px;
    width: 90%;
}

.input-group {
    display: flex;
    flex-direction: column;
    padding: 10px;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
}

.input-group input {
    
}

label {
    display: block;
    font-weight: bold;
    margin: 5px 0;
}

input, textarea {
    display: flex;
    flex-direction: column;
    padding: 10px;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
}


button:hover {
    background: #333;
}

@media (max-width: 600px) {
    .input-group {
        flex-direction: column;
    }
    .form_container{
        padding: 10px;
    }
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
            
            <a href="doctor_login.php">Doctors</a>
            <a href="hospital_login.php">Hospitals</a>
            <a href="contact_us.php">Contact US</a>
            
        </nav>
    </header>

   <nav class="mobile-menu">
        
        <a href="#">Doctors</a>
        <a href="#">Hospitals</a>
        <a href="#">About Us</a>
        <a href="patient_login.php">
            <button>Login</button>
        </a>
    </nav>

    <section class="hero">
        <h1>Digitalize Your Medical <br>Records With <em>Sayhet!</em></h1>
        <p>A one-stop solution to all your healthcare requirements.</p>
        
        <!--<a href="">-->
        <!--    <button>Get Started</button>-->
        <!--</a>-->
        
    </section>
    
    <div class="container">
        <div class="image-box">
            <img src="media/feature2.jpg" alt="Doctor with Patient">
        </div>
        <div class="image-box">
            <img src="media/feature1.jpeg" alt="Doctor with Elderly Patients">
        </div>
    </div>
    
    <h3>Our Speciality</h3> 
        <h1>Where We Excel</h1>
    <div class="container">
        
        
        <div class="grid">
            <div class="card">
                <img src="media/emr.jpeg" alt="EMR System">
                <h2>EMR System</h2>
                <p>An Electronic Medical Record system is the need of the hour, with everything being digital why you should be forced to carry the heavy bag of files.</p>
            </div>
            <div class="card">
                <img src="media/medical_emergency.jpg" alt="Emergency Access">
                <h2>Emergency Access</h2>
                <p>Our System provides a unique QR code for all users so that in times of emergency another individual or doctor can have access to the victim's emergency medical details.</p>
            </div>
            <div class="card">
                <img src="media/book_appointment.jpg" alt="Appointment Booking">
                <h2>Appointment Booking</h2>
                <p>Skip the queue and book appointments with your doctors online with our appointment booking features.</p>
            </div>
            <div class="card">
                <img src="media/period.jpeg" alt="Period Tracking">
                <h2>Period Tracking</h2>
                <p>Fear of surprising periods, not anymore. Track your menstrual cycle with our Period Tracker and keep a check on your menstrual health.</p>
            </div>
            <div class="card">
                <img src="media/hospital.jpg" alt="Hospitals Nearby">
                <h2>Hospitals Nearby</h2>
                <p>Know about hospitals near your area with our hospital nearby feature. Makes an unknown city feel like known.</p>
            </div>
            <div class="card">
                <img src="media/bmi.jpg" alt="BMI Calculator">
                <h2>BMI Calculator</h2>
                <p>BMI helps you know whether or not you are overweight. Upload your body fat details and help you monitor changes in your body.</p>
            </div>
        </div>
    </div>

    <br>
    <br>
    <h2>Our Vision</h2>
    
    <div class="container">
        <div class="vision-image">
            <img src="media/himanshu.png" alt="Himanshu Mahesh Agrawal">
        </div>
   
    </div>
    
    
    
   <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>About</h3>
                <ul>
                    
                    <li><a href="pay_plans.php">Subscription Plans</a></li>
                    <li><a href="faq.php">FAQ</a></li>
                    <li><a href="about_us.php">About Us</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Let Us Help You</h3>
                <ul>
                    <li><a href="privacy_policy">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                    
                    <li><a href="help.php">Help Center</a></li>
                    <li><a href="contact_us.php">Contact Us</a></li>
                    <li><a href="delete_user_account.php">Delete Account</a></li>
                </ul>
            </div>

            
            

            
        </div>
    </footer>

    <script>
        function toggleMenu() {
            document.querySelector(".mobile-menu").classList.toggle("active");
            document.querySelector(".hamburger").classList.toggle("active");
        }
    </script>
</body>

</html>