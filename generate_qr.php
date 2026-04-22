<?php
include('phpqrcode/qrlib.php'); // Include PHP QR Code library

// Fetch the ID from the URL parameter
$id = isset($_GET['id']) ? $_GET['id'] : 'default';

// Generate the QR code URL
$qrText = "https://sayhet.com/info?id=" . urlencode($id);

// Path to store the generated QR code image
$qrFilePath = "qrcodes/qr_$id.png"; 

// Ensure the 'qrcodes' directory exists
if (!file_exists('qrcodes')) {
    mkdir('qrcodes', 0777, true);
}

// Generate the QR code if not already generated
if (!file_exists($qrFilePath)) {
    QRcode::png($qrText, $qrFilePath, QR_ECLEVEL_L, 5);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
     <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  


    <title>Sayhet Health Dashboard</title>
    <style>
    * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            margin-bottom: 20px;
            background-color: #F8F9FC;
            align-content: center;
        }
        .header {
            font-family: 'EB Garamond', serif;
            background-color: #71c6d1;
            padding: 10px;
            text-align: center;
            font-size: 24px;
            color: white;
            font-weight: bold;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;

        }
        .header1 {
            font-family: 'EB Garamond', serif;
            
            padding: 10px;
            text-align: center;
            font-size: 45px;
            color: black;
            font-weight: bold;
            

        }
        .greeting {
            padding: 10px;
            font-size: 16px;
            text-align: left;
            font-family: 'Poppins', sans-serif;
        }
        .greeting-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
        }
        .greeting-name {
            padding: 1px;
            font-size: 16px;
            color: red;
            font-family: 'Poppins', serif;
            font-weight: ;
            font-style: italic;
            
        }
        .grid-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr); /* 2 columns */
    gap: 10px;
    padding: 20px;
}

.grid-item {
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f9f9f9;
    border-radius: 10px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s;
    padding: 5px;
}

.grid-item:hover {
    transform: scale(1.05);
}

.grid-item img {
    width: 100%;  /* Full width of the container */
    height: 80px; /* Fixed height for a rectangular shape */
    object-fit: cover; /* Ensures images maintain aspect ratio */
    border-radius: 5px; /* Optional: Slight rounding */
}


.grid-item span {
    font-size: 16px;
    font-weight: bold;
    font-family: Arial, sans-serif;
}

        .online-consultation {
            text-align: center;
           margin-inline: 20px;
            
           
            border-radius: 10px;
           
        }
        .bottom-nav {
    display: flex;
    justify-content: space-around;
    align-items: center;
    background: white;
    padding: 10px 0;
    position: fixed;
    bottom: 0;
    width: 100%;
    box-shadow: 0px -2px 5px rgba(0, 0, 0, 0.1);
}

.nav-item {
    flex: 1; /* Ensures equal space for each icon */
    text-align: center;
}

.nav-item img {
    width: 28px; /* Adjust icon size */
    height: 28px;
    max-width: 100%; /* Ensures responsiveness */
}

        
        @media screen and (min-width: 768px) { /* For tablets and desktops */
    .mobile-content {
        display: none; /* Hide mobile content */
    }
    .desktop-message {
        display: block; /* Show desktop message */
        text-align: center;
        font-size: 20px;
        padding: 50px;
        color: red;
    }
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* First row: 3 items */
    gap: 20px;
    padding: 20px;
    text-align: center;
    justify-content: center;
}

.feature-item {
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* Second row: Center the last two items */
.feature-item:nth-child(4),
.feature-item:nth-child(5) {
    grid-column: span 1; /* Takes up one column */
    justify-self: center;
}

/* Icon Styling */
.feature-item img {
    width: 60px; /* Adjust size */
    height: auto;
}

/* Text Styling */
.feature-item p {
    font-size: 14px;
    margin-top: 5px;
    color: #333;
}





@media screen and (max-width: 767px) { /* For mobile screens */
    .desktop-message {
        display: none; /* Hide desktop message */
    }
    .mobile-content {
        display: block; /* Show mobile content */
    }
}


.ad-image {
    width: 100%; /* Make it responsive */
    max-height: 150px; /* Adjust height as needed */
    object-fit: cover; /* Ensure proper image fitting */
    margin-top: 10px; /* Add space above the ad */
    border-radius: 5px; /* Optional: rounded corners */
}

.image-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 150px; /* Full viewport height */
            margin-top: 230px;
        }
        img {
            max-width: 100%;
            height: auto;
        }
        
.qr-card {
  margin-top: 50px;
  align-items: center;
  background-color: #fff;
  border-radius: 25px;
  padding: 10px;
  
  
  
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  margin-inline: 10px;
  
}

.button-card {
  
  align-items: center;
  
  border-radius: 25px;
  padding: 30px;
  
p {
            font-size: 1.5rem;
            color: #333;
            text-align: center;
        }
        
        .btn { 
            
            width: 100%;
            padding: 10px;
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
    
    <div class="desktop-message">
    This Page is only available on mobile or tablet.  
    <a href="https://sayhet.com">Back To Home</a>
</div>

    
     <div class="mobile-content">
    <div class="header">SAYHET</div>
    
    
  
  

 <div class="qr-card" id="qrCard">
     
     <div class="header1">SAYHET</div>
     <p style="text-align:center" >EMERGENCY QR CODE </p>
     
    <!-- Display the QR Code -->
    <img src="<?php echo $qrFilePath; ?>" alt="QR Code" style="height:auto; width:100%;">

    <!-- Display the URL for reference -->
     <div style="text-align:center">Scan This QR to share your emergency Information in case of an Emergency</div>
     <br>
     <p style="text-align:center" >Sayhet.com</p>
</div>

<div class="button-card">

   <!-- Download Button -->
    <button class="btn" onclick="saveToGallery()">Save to Device</button>

</div>
    <div class="bottom-nav">
        
    <div class="bottom-nav">
    <div class="nav-item">
        <a href="patient_dashboard.php">
            <img src="media/home1.png" alt="Home">
        </a>
    </div>
    <div class="nav-item">
        <a href="patient_records.php">
            <img src="media/clipboard.png" alt="Appointments">
        </a>
    </div>
    <div class="nav-item">
        <a href="scan.php">
            <img src="media/qr-code.png" alt="Scan">
        </a>
    </div>
    <div class="nav-item">
        <a href="services.php">
            <img src="media/hospital.png" alt="Services">
        </a>
    </div>
    <div class="nav-item">
        <a href="patient_account_info.php">
            <img src="media/user.png" alt="Profile">
        </a>
    </div>
</div>

</div>

    
    </div>
    
   <script>
        function saveToGallery() {
    const qrElement = document.getElementById("qrCard");

    html2canvas(qrElement, { backgroundColor: null }).then(canvas => {
        canvas.toBlob(blob => {
            let fileName = "Sayhet_QR.png";
            let url = URL.createObjectURL(blob);

            // FOR ANDROID WEBVIEW (SAVING TO DEVICE FILES)
            if (window.Android && window.Android.saveImage) {
                let reader = new FileReader();
                reader.readAsDataURL(blob);
                reader.onloadend = function () {
                    let base64data = reader.result.split(',')[1]; // Get Base64 part
                    window.Android.saveImage(base64data, fileName);
                    alert("QR Code saved to device files!");
                };
                return;
            }

            // FOR DESKTOP & OTHER DEVICES (TRIGGER DOWNLOAD)
            let link = document.createElement("a");
            link.href = url;
            link.download = fileName;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }, "image/png");
    });
}

    </script>
</body>
</html>
