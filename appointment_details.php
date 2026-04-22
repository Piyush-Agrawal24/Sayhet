<?php
session_start();
include 'config.php'; // Include database connection
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Ensure the doctor is logged in
if (!isset($_SESSION['email'])) {
    // Check if the remember_me_token cookie exists
    if (isset($_COOKIE['doctor_remember_me_token'])) {
        $token = $_COOKIE['doctor_remember_me_token'];

        // Verify the token in the database
        $sql = "SELECT email FROM doctors WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $doctor = $result->fetch_assoc();
            $_SESSION['email'] = $doctor['email']; // Log in the doctor
        } else {
            header("Location: doctor_login.php");
            exit();
        }
    } else {
        header("Location: doctor_login.php");
        exit();
    }
}

// Get the doctor's email from the session
$doctor_email = $_SESSION['email'];

// Fetch doctor details from the database
$sql = "SELECT id, first_name, last_name, dob, mobile, sex, blood_group, mci_number, state_council, 
               ug_college, pg_college, degree, experience, speciality, hospital_name, location, city, email, profile_image
        FROM doctors WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $doctor_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $doctor = $result->fetch_assoc();
    $_SESSION['doctor_id'] = $doctor['id']; // Store doctor_id in session
} else {
    echo "Doctor not found!";
    exit();
}

// Check if user_id is passed in URL and store it in session
if (isset($_GET['id'])) {
    $_SESSION['user_id'] = $_GET['id']; // Store user_id in session
}

$doctor_id = $_SESSION['doctor_id'];
$user_id = $_SESSION['user_id'] ?? null;

// Fetch patient details
$patient_query = "SELECT * FROM users WHERE id = ?";
$patient_stmt = $link->prepare($patient_query);
$patient_stmt->bind_param("i", $user_id);
$patient_stmt->execute();
$patient_result = $patient_stmt->get_result();
$patient = $patient_result->fetch_assoc();

// Fetch appointment details
$appointment_query = "SELECT appointment_date, appointment_time FROM appointments WHERE doctor_id = ? AND user_id = ? LIMIT 1";
$appointment_stmt = $link->prepare($appointment_query);
$appointment_stmt->bind_param("ii", $doctor_id, $user_id);
$appointment_stmt->execute();
$appointment_result = $appointment_stmt->get_result();
$appointment = $appointment_result->fetch_assoc();

// Fetch patient medical history (previous documents)
$history_query = "SELECT * FROM user_records WHERE user_id = ? ORDER BY uploaded_at DESC";
$history_stmt = $link->prepare($history_query);
$history_stmt->bind_param("i", $user_id);
$history_stmt->execute();
$history_result = $history_stmt->get_result();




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
       echo "<script>
            alert('Document uploaded successfully!');
            window.location.href = 'appointment_details.php?id=$user_id';
        </script>";
    } else {
        echo "<script>alert('Error uploading document!');</script>";
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medical Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Helvetica, Arial, sans-serif;
    }

    body {
        display: flex;
        min-height: 100vh;
        background-color: #eaf7ff;
    }

    .sidebar {
        width: 260px;
        background-color: #f8f9fa;
        padding: 20px;
        height: 100vh; /* Full height of viewport */
        position: fixed; /* Keeps it fixed to the screen */
        top: 0;
        left: 0;
        display: flex;
        flex-direction: column;
       
    }


    .sidebar ul {
        list-style: none;
        padding-left: 0;
    }

    .sidebar ul li {
        padding: 10px;
        border-radius: 10px;
        cursor: pointer;
        transition: background 0.3s;
    }
    
    .image_container {
        text-align: center;
    }
    
    .logo {
        width: 100px; /* Adjust as needed */
        margin-bottom: 15px;
        border-radius: 25px;
        padding-top: 100px;
        border-radius: 25px;
    }

    .sidebar ul li:hover, .sidebar ul li.active {
        background-color: #71c6d1;
        color: white;
    }

    .content {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        padding-top: 110px;
        margin-left: 260px; /* Same width as the sidebar */
    }

    .page {
        display: none;
    }

    .page.active {
        display: block;
    }
    .header {
    width: 100%;
    padding: 15px 20px;
    background-color: #f8f9fa;
    
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
}

.greeting {
    font-size: 1.5rem; /* Increase text size */
    font-weight: bold;
    color: #333;
}

.profile-section {
    display: flex;
    align-items: center;
}

.profile-icon {
    width: 60px; /* Increase profile icon size */
    height: 60px;
    border-radius: 50%;
    cursor: pointer;
}

.dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    background: white;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    overflow: hidden;
}

.profile-dropdown {
    position: relative;
}

.profile-dropdown:hover .dropdown-menu {
    display: block;
}

.dropdown-menu a {
    display: block;
    padding: 10px 15px;
    color: #333;
    text-decoration: none;
}

.dropdown-menu a:hover {
    background: #eee;
}

.file-preview img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 5px;
    }
    .card {
        border-radius: 10px;
        transition: transform 0.2s;
    }
    
    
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

  </style>
</head>
<body>
    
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
            <input type="text"  value=" Dr. <?php echo $doctor['first_name'] . " " . $doctor['last_name']; ?>" name="doctor_name" placeholder="Enter Doctor's Name" >

            <label for="hospital_name">Hospital Name</label>
            <input type="text" value="<?php echo $doctor['hospital_name'] ; ?>" name="hospital_name" placeholder="Enter Hospital Name" >

            <label for="lab_name">Lab Name</label>
            <input type="text" name="lab_name" placeholder="Enter Lab Name" >

            <p>Supported File types (JPG, JPEG, PNG, PDF)</p>
            <input type="file" name="document" accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,image/*" required>



            <button type="submit">Upload</button>
        </form>
        <p id="message"></p>
    </div>
</div>


<!-- Floating Button -->
<div class="floating-button" onclick="openModal()">
    <i class="fas fa-plus"></i>
</div>


    <header class="header">
    <div class="greeting">
        <?php 
        date_default_timezone_set('Asia/Kolkata'); // Set timezone to IST (Indian Standard Time)
        $hour = date("H");
        if ($hour < 12) {
            $greeting = "Good morning";
        } elseif ($hour < 18) {
            $greeting = "Good afternoon";
        } else {
            $greeting = "Good evening";
        }
        ?>
        <span class="user-name"><?php echo $greeting . ', Dr. ' . htmlspecialchars($doctor['first_name']) . '!'; ?></span>
    </div>

    <div class="profile-section">
        <div class="profile-dropdown">
            <img src="<?php echo !empty($doctor['profile_image']) ? htmlspecialchars($doctor['profile_image']) : 'media/doctor.png'; ?>" 
             alt="Profile" 
             class="profile-icon" 
             onclick="toggleDropdown()">

            <div class="dropdown-menu" id="dropdownMenu">
                <a href="doctor_account_info.php">Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</header>

        
    <aside class="sidebar">
        <div class="image_container">
        <img src="media/logo.png" alt="Logo" class="logo">
        </div>
        <ul>
            <li class="menu-item active" data-page="patient-details">Patient Details</li>
            <li class="menu-item" onclick="redirectToPrescription()">Prescription</li>
            <li class="menu-item" data-page="previous-visits">Previous Visits</li>
            <li class="menu-item" onclick="redirectToDashboard()">Dashboard</li>
        </ul>
    </aside>
    
    
   <div class="content">
    <div class="patient-details card p-3 mb-4">
        <h2 class="mb-3">Patient Details</h2>
        <div class="row">
            <div class="col-md-6">
                <p><strong>Name:</strong> <?php echo $patient['first_name'] . " " . $patient['last_name']; ?></p>
                <p><strong>Date of Birth:</strong> <?php echo $patient['dob']; ?></p>
                <p><strong>Gender:</strong> <?php echo $patient['sex']; ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Mobile:</strong> <?php echo $patient['mobile']; ?></p>
                <p><strong>Blood Group:</strong> <?php echo $patient['blood_group']; ?></p>
            </div>
        </div>
    </div>

    <div class="appointment-details card p-3 mb-4">
        <h3 class="mb-3">Appointment Details</h3>
        <p><strong>Date:</strong> <?php echo $appointment['appointment_date']; ?></p>
        <p><strong>Time:</strong> <?php echo $appointment['appointment_time']; ?></p>
    </div>

    <div class="medical-history">
        <h3 class="mb-3">Medical History</h3>
        <div class="row">
            <?php while ($history = $history_result->fetch_assoc()): ?>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h6 class="card-title"><?php echo $history['document_type']; ?></h6>
                            <div class="file-preview">
                                <?php 
                                $file_extension = pathinfo($history['file_path'], PATHINFO_EXTENSION);
                                if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                                    echo "<img src='{$history['file_path']}' class='img-fluid' alt='Document Preview'>";
                                } elseif ($file_extension === 'pdf') {
                                    echo "<iframe src='{$history['file_path']}' width='100%' height='150'></iframe>";
                                } else {
                                    echo "<p>No preview available</p>";
                                }
                                ?>
                            </div>
                            <a href="<?php echo $history['file_path']; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View File</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="text-center mt-4">
        <button class="btn btn-success" onclick="redirectToPrescription()">Create Prescription</button>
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
        
        
    document.addEventListener("DOMContentLoaded", function () {
        // Load last active menu item and page from localStorage
        const lastActiveMenu = localStorage.getItem("activeMenu");
        const lastActivePage = localStorage.getItem("activePage");

        if (lastActiveMenu && lastActivePage) {
            document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));

            const menuItem = document.querySelector(`.menu-item[data-page="${lastActivePage}"]`);
            const page = document.getElementById(lastActivePage);

            if (menuItem && page) {
                menuItem.classList.add('active');
                page.classList.add('active');
            }
        }

        // Menu click event
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function () {
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');

                document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
                const pageId = this.getAttribute('data-page');
                document.getElementById(pageId).classList.add('active');

                // Store active menu item and page in localStorage
                localStorage.setItem("activeMenu", this.getAttribute('data-page'));
                localStorage.setItem("activePage", pageId);
            });
        });

        function toggleDropdown() {
            var dropdown = document.getElementById("dropdownMenu");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }

        // Close dropdown when clicking outside
        document.addEventListener("click", function (event) {
            var dropdown = document.getElementById("dropdownMenu");
            var profileIcon = document.querySelector(".profile-icon");
            if (!profileIcon.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.style.display = "none";
            }
        });
    });
    
    function redirectToDashboard() {
        window.location.href = "doctor_dashboard.php";
    }
    
    function redirectToPrescription() {
        window.location.href = "doctor_create_report.php";
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
