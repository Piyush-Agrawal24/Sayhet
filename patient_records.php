
<?php
session_start();
include 'config.php';

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['remember_me_token'])) {
        $token = $_COOKIE['remember_me_token'];
        $sql = "SELECT email FROM users WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['email'] = $user['email'];
        } else {
            header("Location: patient_login.php");
            exit();
        }
    } else {
        header("Location: patient_login.php");
        exit();
    }
}

// Fetch user details
$user_email = $_SESSION['email'];
$sql = "SELECT id, first_name, last_name FROM users WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$user_id = $user['id'];

// Handle document upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['document'])) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fileName = basename($_FILES['document']['name']);
    $filePath = $uploadDir . $fileName;
    $documentType = $_POST['document_type'];
    $Docname = $_POST['doctor_name'];
    $hospital = $_POST['hospital_name'];
    $labname = $_POST['lab_name'];

    if (move_uploaded_file($_FILES['document']['tmp_name'], $filePath)) {
        $stmt = $link->prepare("INSERT INTO user_records (user_id, document_type, file_path, doctor_name, hospital_name,lab_name) VALUES (?, ?, ?,?,?,?)");
        $stmt->bind_param("isssss", $user_id, $documentType, $filePath, $Docname,$hospital,$labname);
        $stmt->execute();
        echo "<script>alert('Document uploaded successfully!'); window.location.href='patient_records.php';</script>";
    } else {
        echo "<script>alert('Error uploading document!');</script>";
    }
}


$stmt = $link->prepare("SELECT * FROM user_records WHERE user_id = ? ORDER BY uploaded_at DESC ");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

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
     



    <title>Sayhet Health Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            margin-bottom: 60px;
            background-color: #F8F9FC;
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
        
   /* Floating Button */
.floating-button {
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 60px;
    height: 60px;
    background-color: #7DD1CF;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: bold;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

.floating-button:hover {
    background-color: #7DD1CF;
    transform: scale(1.1);
}

/* Modal Styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            width: 80%;
            max-width: 600px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .close {
            float: right;
            font-size: 24px;
            cursor: pointer;
        }

        input, select {
            width: 100%;
            margin: 10px 0;
            padding: 8px;
        }

        button {
            background-color: #7DD1CF;
            border-radius: 25px;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }

.category-filters {
        display: flex;
        flex-wrap: nowrap; /* Keeps all buttons in a single row */
        overflow-x: auto; /* Enables horizontal scrolling */
        white-space: nowrap;
        scroll-snap-type: x mandatory; /* Smooth scrolling effect */
        -webkit-overflow-scrolling: touch; /* Smooth scrolling on iOS */
        margin-top: 10px;
    }
    
    /* Hide scrollbar but keep scrolling functional */
    .category-filters::-webkit-scrollbar {
        display: none;
    }
    
    .category-filters button {
        flex: 0 0 auto; /* Prevents buttons from shrinking */
        padding: 10px 12px; /* Reduced padding */
        border: none;
        background: #ffffff; /* White background */
        color: #333;
        font-size: 15px;
        font-weight: 500;
        border-radius: 15px; /* Softer rounded edges */
        cursor: pointer;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #ddd; /* Light border for a clean look */
        margin-right: 8px; /* Space between buttons */
        scroll-snap-align: center;
        min-width: 90px; /* Reduced width */
        text-align: center;
    }
    
    /* Hover and Active State */
    .category-filters button:hover {
        background: #7DD1CF;
        color: white;
        border-color: black;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
    }
    
    .category-filters button:active {
        background: #0056b3;
        color: white;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .category-filters {
            padding: 8px;
        }
    
        .category-filters button {
            padding: 5px 10px;
            font-size: 12px;
            width: 60px; /* Further reduced width for smaller screens */
        }
    }
    
    @media (max-width: 480px) {
        .category-filters {
            padding: 6px;
        }
    
        .category-filters button {
            padding: 8px 12px;
            font-size: 12px;
            width: 60px; /* Even smaller width for compact view */
        }
    }
    
    @media (min-width: 769px) {
        .category-filters-container {
            display: flex;
            justify-content: center; /* Center the entire filter row */
            padding: 6px;
        }
    
        .category-filters {
            justify-content: center; /* Keep filters aligned to center */
            max-width: 60%;
        }
    
        .category-filters button {
            padding: 6px 12px;
            font-size: 12px;
            width: 60px; /* Smaller width for compact layout */
        }
    }
    
    .doc-card {
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out;
            padding: 12px;
            cursor: pointer;
            margin: 15px;
        }
        .doc-card:hover {
            transform: translateY(-5px);
        }
        .preview-box {
            width: 60px;
            height: 60px;
            flex-shrink: 0;
            border-radius: 12px;
            background-color: #e9ecef;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .doc-details {
            margin-left: 15px;
            flex-grow: 1;
        }
        .document-type {
            font-size: 16px;
            font-weight: bold;
            color: #007bff;
        }
        .doc-info {
            font-size: 14px;
            color: #555;
        }
        .date {
            font-size: 12px;
            color: #888;
        }
        /* Icons on Right Side */
.icon-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
    align-items: center;
}

.icon-actions a {
    color: #555;
    font-size: 18px;
    transition: color 0.2s;
}

.icon-actions a:hover {
    color: #007bff;
}

.icon-actions a.text-danger:hover {
    color: #dc3545;
}

.delete-btn {
    background-color: #7DD1CF;
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
    margin-left: 100px;
    margin-bottom: 10px;
}

.delete-btn:hover {
    background-color: #2f8280;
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
    
<!-- Floating Button -->
<div class="floating-button" onclick="openModal()">
    <i class="fas fa-plus"></i>
</div>

<!-- Modal -->
<div id="uploadModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Upload Document</h2>
        <form id="uploadForm" action="" method="POST" enctype="multipart/form-data">
            <label for="document_type">Document Type</label>
            <select name="document_type" required>
                <option value="Prescriptions">Prescriptions</option>
                <option value="Lab Tests">Lab Tests</option>
                <option value="Scans">Scans</option>
                <option value="Implants">Implants</option>
                <option value="Vaccinations">Vaccinations</option>
                <option value="Others">Others</option>
            </select>

            <label for="doctor_name">Doctor Name</label>
            <input type="text" name="doctor_name" placeholder="Enter Doctor's Name" >

            <label for="hospital_name">Hospital Name</label>
            <input type="text" name="hospital_name" placeholder="Enter Hospital Name" >

            <label for="lab_name">Lab Name</label>
            <input type="text" name="lab_name" placeholder="Enter Lab Name" >

            <p>Supported File types (JPG, JPEG, PNG, PDF)</p>
            <input type="file" name="document" accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,image/*" required>



            <button type="submit">Upload</button>
        </form>
        <p id="message"></p>
    </div>
</div>


<h2 class="mb-3" style="margin-left:15px; font-style: Poppins;">User Documents</h2>

    <div class="category-filters">
            <button onclick="filterDocuments('All')">All</button>
            <button onclick="filterDocuments('Lab Tests')">Lab Tests</button>
            <button onclick="filterDocuments('Prescriptions')">Prescriptions</button>
            <button onclick="filterDocuments('Scans')">Scans</button>
            <button onclick="filterDocuments('Implants')">Implants</button>
            <button onclick="filterDocuments('Vaccinations')">Vaccinations</button>
            <button onclick="filterDocuments('Others')">Others</button>
        </div>
  
  
 
    
<div class="container mt-4">
    
    <div class="row">
        <?php while ($row = $result->fetch_assoc()): ?>
            
                 <div class="col-md-6 document-card" data-category="<?= htmlspecialchars($row['document_type']) ?>">
          
                <div class="doc-card mb-3">
                    <!-- Document Preview -->
                    <div class="preview-box" onclick="window.open('<?= htmlspecialchars($row['file_path']) ?>', '_blank')">
                        <img src="<?= htmlspecialchars($row['file_path']) ?>" alt="Document Preview" onerror="this.onerror=null; this.src='media/docs.png';">
                    </div>

                    <!-- Document Details -->
                    <div class="doc-details">
                        <div class="document-type"><?= htmlspecialchars($row['document_type']) ?></div>
                        <div class="doc-info"><?= htmlspecialchars($row['doctor_name']) ?></div>
                        <div class="doc-info"><?= htmlspecialchars($row['hospital_name']) ?></div>
                        <div class="doc-info"><?= htmlspecialchars($row['lab_name']) ?></div>
                        <div class="date"><?= htmlspecialchars($row['uploaded_at']) ?></div>
                       <div class="date" style="text-align: right;">
                            <a href="javascript:void(0);" onclick="deleteDocument(<?= $row['id']; ?>)" style="text-decoration: none; color: red; font-size: 18px;">
                                &#x2716;
                            </a>
                        </div>

                        
                    </div>
                    <!-- Delete Button -->
                  
                </div>
                
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



  
    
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
        function openModal() {
            document.getElementById("uploadModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("uploadModal").style.display = "none";
        }
        
        
      
    function filterDocuments(category) {
        let documents = document.querySelectorAll('.document-card');
        
        documents.forEach(doc => {
            let docCategory = doc.getAttribute('data-category');

            if (category === 'All' || docCategory === category) {
                doc.style.display = 'block'; // Show matching documents
            } else {
                doc.style.display = 'none'; // Hide others
            }
        });
    }



        // Close modal when clicking outside
        window.onclick = function(event) {
            let modal = document.getElementById("uploadModal");
            if (event.target === modal) {
                closeModal();
            }
        };
        
        
        function deleteDocument(id) {
            if (confirm("Are you sure you want to delete this document?")) {
                fetch('delete_document', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        alert("Document deleted successfully!");
                        location.reload();
                    } else {
                        alert("Error: " + data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
    </script>
</body>
</html>
