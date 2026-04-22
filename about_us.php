<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            
            padding: 20px;
            line-height: 1.6;
            margin-top: 120px;
        }
        .content{
            padding: 20px;
        }
        h1, h2 {
            color: #333;
        }
        .content {
            text-align: justify;
        }
        .back-button {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #007bff;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .back-button:hover {
            text-decoration: underline;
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
            
            
             <a href="index.html" class="back-button" style=" color:black;">&#8592; Back to Home</a> 
        </nav>
    </header>
    
 
    
    <div class="content">
       <h1>About Us – Sayhet</h1>
        <p>Welcome to Sayhet, where we revolutionize healthcare management with cutting-edge technology.</p>
        
        <h2>Our Mission</h2>
        <p>Our mission is simple: to help healthcare professionals streamline their operations, enhance patient care, and optimize hospital management through innovative software solutions.</p>
        
        <h2>What We Do</h2>
        <ul>
            <li><strong>Electronic Medical Records (EMR):</strong> Securely stores patient data, making it easily accessible and up-to-date.</li>
            <li><strong>Hospital Management System (HMS):</strong> Integrates patient scheduling, billing, pharmacy, and inventory management into one cohesive platform.</li>
            <li><strong>Advanced Reporting and Analytics:</strong> Provides insights into patient care, operational efficiency, and financial performance.</li>
        </ul>
        
        <h2>Why Choose Sayhet?</h2>
        <ul>
            <li><strong>User-Friendly Interface:</strong> Intuitive platform with no steep learning curve.</li>
            <li><strong>Security and Compliance:</strong> Complies with HIPAA and GDPR regulations to protect patient data.</li>
            <li><strong>Customization and Flexibility:</strong> Customizable features to fit various healthcare facilities.</li>
            <li><strong>Reliable Support:</strong> Dedicated customer support team for seamless assistance.</li>
        </ul>
        
        <h2>Our Vision</h2>
        <p>We envision a world where healthcare providers can focus more on patient care and less on administrative tasks. By leveraging advanced technology, we strive to improve healthcare outcomes and promote a higher standard of care.</p>
        
        <h2>Join Us on the Journey</h2>
        <p>We are constantly evolving to meet the dynamic needs of the healthcare industry. Whether you're looking for an EMR system or a full hospital management solution, Sayhet is here to help.</p>
        
        <p>Thank you for choosing Sayhet—where healthcare meets innovation.</p>
        <div class="footer">For more information, feel free to contact us or explore our services further!</div>

    </div>
    
    
  
</body>
</html>