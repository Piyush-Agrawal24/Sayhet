<?php
// Check if the cookie is set
if (!isset($_COOKIE['first_visit'])) {
    // This is the user's first visit, show the page

    // Set a cookie to mark that the user has visited
    setcookie('first_visit', '1', time() + (60 * 60 * 24 * 365), '/'); // Expires in 1 year

    // Continue showing the page content
} else {
    // User has visited before, redirect to another page
    header("Location: patient_dashboard.php"); // Redirect to another page
    exit(); // Make sure no further code is executed
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
    <title>Sayhet</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Helvetica, Arial, sans-serif;
        }
        
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            
            background: linear-gradient(to bottom, #E6FAF8, #CCF3F1, #A8E6E3, #7DD1CF);
        }
        
        .container {
            width: auto;
            height: 100vh;
            background: #ffffff;
            
            overflow: hidden;
            position: relative;
            text-align: center;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .header {
            font-family: 'EB Garamond', serif;
            font-size: 38px;
            font-weight: bold;
            margin-top: 10px;
        }
        
        .image-container {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
            position: absolute;
            transition: opacity 1s ease-in-out;
        }
        
        .title {
            font-family: 'Poppins', serif;
            font-size: 22px;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-bottom: 10px;
        }
        
        .pagination span {
            width: 10px;
            height: 10px;
            margin: 0 5px;
            background: #ddd;
            border-radius: 50%;
            display: inline-block;
        }
        
        .pagination .active {
            background: #7DD1CF;
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            background: #7DD1CF;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 18px;
            cursor: pointer;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">SAYHET</div>
        <div class="image-container">
            <img src="media/doctor1.png" class="slide" style="opacity:1;" alt="Doctor 1">
            <img src="media/doctor2.png" class="slide" style="opacity:0;" alt="Doctor 2">
            <img src="media/doctor3.png" class="slide" style="opacity:0;" alt="Doctor 3">
        </div>
        <br>
        <div class="pagination">
            <span class="dot active"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
        
        <div class="title">A one-stop solution to all your healthcare requirements.</div>
        <a href = "patient_signup.php" class="btn" > Get Started</a>
    </div>
    <script>
        let index = 0;
        function showSlides() {
            let slides = document.querySelectorAll('.slide');
            let dots = document.querySelectorAll('.dot');
            
            slides.forEach((slide, i) => {
                slide.style.opacity = i === index ? "1" : "0";
                dots[i].classList.toggle("active", i === index);
            });
            
            index = (index + 1) % slides.length;
            setTimeout(showSlides, 3000);
        }
        
        document.addEventListener("DOMContentLoaded", showSlides);
    </script>
</body>
</html>
