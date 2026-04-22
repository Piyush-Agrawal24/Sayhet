<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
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
        <h1>Contact Us – Sayhet</h1>
        <p>Thank you for visiting Sayhet—your trusted partner in Electronic Medical Records (EMR) and Hospital Management System (HMS) solutions. We’re here to assist you with any inquiries, technical support, or general feedback. Whether you're looking to learn more about our services or need help with your account, we’re just a message or call away!</p>
        
        <h2>Our Contact Information</h2>
        <h3>Support Team</h3>
        <p>If you need assistance, have questions, or require technical support, please don’t hesitate to get in touch with our dedicated support team. We’re here to help you.</p>
        <ul>
            <li>Email Support: <a href="mailto:support@sayhet.com">support@sayhet.com</a></li>
            <li>Phone Support: +91 77448 69069</li>
            <li>Live Chat: Click the chat icon on the bottom right of your screen to speak with a support agent in real-time.</li>
        </ul>
        
        <h3>Sales & Partnerships</h3>
        <p>Interested in learning more about Sayhet’s services, pricing, or partnership opportunities? Our sales team is available to provide the information you need.</p>
        <ul>
            <li>Email Sales: <a href="mailto:sales@sayhet.com">sales@sayhet.com</a></li>
            <li>Phone Sales: +91 77448 69069</li>
        </ul>
        
        <h3>General Inquiries</h3>
        <p>For general questions or feedback, feel free to reach out to us via our contact form or at the contact details below.</p>
        <ul>
            <li>Email: <a href="mailto:info@sayhet.com">info@sayhet.com</a></li>
            <li>Phone: +91 77448 69069</li>
        </ul>
        
        <h2>Our Office Location</h2>
        <p>If you would like to visit us in person or send us mail, you can find our office at:</p>
        <p><strong>Sayhet Headquarters</strong><br>
        Plot No. 15/7 Sugandh Nagar,<br>
        Bh. Korke Nagar, 100ft. Road,<br>
        Malegaon Road, Dhule - 424001<br>
        Maharashtra, India</p>
        
        <h2>Business Hours</h2>
        <p>Our team is available to assist you during the following hours:</p>
        <ul>
            <li>Monday to Friday: 9:00 AM – 6:00 PM (Local Time)</li>
            <li>Saturday & Sunday: Closed</li>
        </ul>
        
        <p>We’re excited to hear from you and assist in enhancing your healthcare management with Sayhet. Feel free to contact us anytime—we’re here to help!</p>
        
        <p>Thank you for choosing Sayhet—where healthcare meets innovation.</p>
  
    </div>
    
    
  
</body>
</html>