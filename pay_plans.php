<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Plans</title>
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
        <h1>Payment Terms</h1>
        
        <h2>Subscription Plans:</h2>
        <p><strong>1. Basic Plan – Rupees 199/6 months (Auto Pay)</strong></p>
        <h3>Features Accessible for Basic Plan</h3>
        <ul>
            <li>Data storage of 500 MB to store unlimited medical records.</li>
            <li>Access to book unlimited appointments.</li>
            <li>Know about your BMI.</li>
            <li>Track your period cycle (for females).</li>
            <li>Know about hospitals nearby.</li>
            <li>Share your emergency information via QR code.</li>
        </ul>

        <h2>Payment Terms:</h2>
        <h3>1. Billing Frequency</h3>
        <p>Semi-annual Subscription: Sayhet charges users on a semi-annual basis. The subscription fee is due at the start of each billing cycle.</p>

        <h3>2. Payment Methods</h3>
        <ul>
            <li>Credit/Debit Cards: Visa, MasterCard, American Express, Discover.</li>
            <li>PayPal.</li>
            <li>Gift Cards: Netflix gift cards (in some regions).</li>
            <li>Direct Debit/Bank Account (in certain countries).</li>
            <li>Mobile Payments (in certain regions).</li>
        </ul>

        <h3>3. Free Trial Period</h3>
        <p>Sayhet doesn’t offer a free trial. Users must enter payment details after sign-up and will be billed on a semi-annual basis.</p>

        <h3>4. Automatic Renewal</h3>
        <p>Subscriptions renew automatically at the end of each billing cycle unless canceled before the renewal date.</p>

        <h3>5. Late Payments</h3>
        <p>Sayhet doesn’t charge late fees, but if payment fails, attempts will be made again. If unsuccessful, the account may be suspended.</p>

        <h3>6. Price Changes</h3>
        <p>Sayhet reserves the right to increase subscription fees due to inflation, new content, or service upgrades. Users will be notified in advance.</p>

        <h3>7. Taxes</h3>
        <p>Subscription fees may be subject to sales tax, VAT, or GST based on the country or region.</p>

        <h3>8. Cancellation Terms</h3>
        <p>Users can cancel anytime, but no refunds are provided for partial subscriptions. Access remains until the end of the billing cycle.</p>
    </div>
    
    
  
</body>
</html>