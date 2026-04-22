<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help center</title>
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
   <h1>Help Center – Sayhet</h1>
        <p>Welcome to the Sayhet Help Center! We are here to assist you with any questions or issues you may encounter while using our Electronic Medical Records (EMR) and Hospital Management System (HMS) services. Whether you're a healthcare provider, administrator, or patient, our goal is to ensure you get the most out of our platform.</p>
        
        <h2>Getting Started</h2>
        <h3>1. How to Create an Account</h3>
        <ul>
            <li>Visit our Sign Up page.</li>
            <li>Enter your personal and practice details.</li>
            <li>Choose your subscription plan.</li>
            <li>Verify your email address.</li>
            <li>Log in to your account and start using our EMR/HMS features.</li>
        </ul>
        
        <h3>2. System Requirements</h3>
        <ul>
            <li>Browser: Latest version of Google Chrome, Mozilla Firefox, Safari, or Microsoft Edge.</li>
            <li>Operating System: Windows, macOS, or any modern Linux distribution.</li>
            <li>Internet: Stable internet connection (broadband recommended).</li>
        </ul>
        
        <h2>Account Management</h2>
        <h3>1. How to Reset Your Password</h3>
        <ul>
            <li>Go to the Login Page.</li>
            <li>Click on "Forgot Password".</li>
            <li>Enter your email address, and we'll send you a password reset link.</li>
            <li>Follow the instructions to create a new password.</li>
        </ul>
        
        <h3>2. How to Update Your Profile Information</h3>
        <ul>
            <li>Log in to your account.</li>
            <li>Go to Account Settings.</li>
            <li>Edit the required fields and click Save Changes.</li>
        </ul>
        
        <h3>3. How to Delete Your Account</h3>
        <p>If you wish to delete your Sayhet account, please contact our support team at <a href="mailto:support@sayhet.com">support@sayhet.com</a>.</p>
        <p><strong>Note:</strong> Account deletion is permanent and cannot be undone.</p>
        
        <h2>EMR & HMS Features</h2>
        <h3>1. How to Manage Patient Records</h3>
        <ul>
            <li>Go to the Patient Management tab in the dashboard.</li>
            <li>Click on Add New Patient to input their details, medical history, and current treatment plans.</li>
            <li>To update an existing patient’s record, click on their name, make the necessary changes, and save the updates.</li>
        </ul>
        
        <h3>2. Scheduling Appointments</h3>
        <ul>
            <li>Go to the Appointments tab.</li>
            <li>Click on Schedule New Appointment.</li>
            <li>Select the patient, provider, date, and time.</li>
            <li>Click Save to confirm the appointment.</li>
        </ul>
        
        <h3>3. Billing and Payments</h3>
        <ul>
            <li>Go to the Billing section.</li>
            <li>Click on Create Invoice and enter the necessary charges.</li>
            <li>Choose the payment method and send the invoice to the patient or payer.</li>
        </ul>
        
        <h3>4. Inventory Management</h3>
        <ul>
            <li>Go to the Inventory tab.</li>
            <li>Add or remove items as needed, and track stock levels.</li>
            <li>Set up alerts for low inventory levels to ensure timely restocking.</li>
        </ul>
        
        <h2>Subscription & Payments</h2>
        <h3>1. How to Choose or Change Your Subscription Plan</h3>
        <ul>
            <li>Log in to your account.</li>
            <li>Go to Subscription Settings.</li>
            <li>Choose a new plan and click Upgrade/Change Plan.</li>
            <li>Enter your payment details to confirm.</li>
        </ul>
        
        <h2>Support & Contact</h2>
        <h3>1. How to Contact Support</h3>
        <p>If you need assistance, our support team is available to help you. You can contact us:</p>
        <ul>
            <li>Email: <a href="mailto:support@sayhet.com">support@sayhet.com</a></li>
            <li>Phone: +91 77448 69069</li>
        </ul>
        
        <h3>2. Frequently Asked Questions (FAQs)</h3>
        <p>Check out our FAQ page for quick answers to common questions about Sayhet’s EMR and HMS services.</p>
        
        <h3>3. System Maintenance & Updates</h3>
        <ul>
            <li>Scheduled Maintenance: Sayhet conducts routine maintenance to improve system performance. During maintenance windows, the platform may experience temporary downtime. We will notify you in advance via email or the dashboard.</li>
            <li>Feature Updates: We continually enhance Sayhet with new features and improvements. To stay updated on the latest releases, check our Release Notes or subscribe to our newsletter.</li>
        </ul>
        
        <h2>Need More Help?</h2>
        <p>If you can’t find the answer you’re looking for, feel free to reach out to our support team. We’re here to ensure your experience with Sayhet is smooth and seamless.</p>
        <p>Thank you for using Sayhet—your trusted partner in healthcare management!</p>
    
    </div>
    
    
  
</body>
</html>