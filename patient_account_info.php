<?php


session_start();
include 'config.php';

if (!isset($_SESSION['email'])) {
    die("Unauthorized access!");
}

$email = $_SESSION['email'];


// Fetch user data
$query = "SELECT id, profile_picture FROM users WHERE email = '$email'";
$result = mysqli_query($link, $query);
$user = mysqli_fetch_assoc($result);
$userId = htmlspecialchars($user['id'] ?? '');
$profile_picture = !empty($user['profile_picture']) ? $user['profile_picture'] : 'default-avatar.png';

// Handle file upload if request is POST (AJAX request)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    if (!empty($userId)) {
        $uploadDir = 'profile/'; // Folder to store uploaded images
        $fileTmp = $_FILES['profile_pic']['tmp_name'];
        $fileExt = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $newFileName = "profile_" . time() . "." . $fileExt;
        $filePath = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmp, $filePath)) {
            // Update database with new profile picture path
            $updateQuery = "UPDATE users SET profile_picture = '$filePath' WHERE id = '$userId'";
            if (mysqli_query($link, $updateQuery)) {
                echo json_encode(["success" => true, "profile_picture" => $filePath]);
                exit();
            } else {
                echo json_encode(["success" => false, "message" => "Database update failed"]);
                exit();
            }
        } else {
            echo json_encode(["success" => false, "message" => "File upload failed"]);
            exit();
        }
    } else {
        echo json_encode(["success" => false, "message" => "User ID missing!"]);
        exit();
    }
}

// Fetch user data securely
$stmt = $link->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Error fetching user data: " . $stmt->error);
}

$user = $result->fetch_assoc();
if (!$user) {
    die("User not found!");
}

// Profile picture handling
$profile_picture = !empty($user['profile_picture']) ? $user['profile_picture'] : 'media/student.png';

// Assign values securely with null check
$Id = htmlspecialchars($user['id'] ?? '');
$first_name = htmlspecialchars($user['first_name'] ?? '');
$last_name = htmlspecialchars($user['last_name'] ?? '');
$mobile = htmlspecialchars($user['mobile'] ?? '');
$sex = htmlspecialchars($user['sex'] ?? '');
$dob = htmlspecialchars($user['dob'] ?? '');
$blood_group = htmlspecialchars($user['blood_group'] ?? '');
$occupation = htmlspecialchars($user['occupation'] ?? '');
$marital_status = htmlspecialchars($user['marital_status'] ?? '');
$aadhar_number = htmlspecialchars($user['aadhar_number'] ?? '');
$address = htmlspecialchars($user['address'] ?? '');
$street = htmlspecialchars($user['street'] ?? '');
$city = htmlspecialchars($user['city'] ?? '');
$district = htmlspecialchars($user['district'] ?? '');
$state = htmlspecialchars($user['state'] ?? '');

// Contact Person 1
$contact1_name = htmlspecialchars($user['contact1_name'] ?? '');
$contact1_phone = htmlspecialchars($user['contact1_mobile'] ?? '');
$contact1_relationship = htmlspecialchars($user['contact1_relationship'] ?? '');
$contact1_city = htmlspecialchars($user['contact1_city'] ?? '');

// Contact Person 2
$contact2_name = htmlspecialchars($user['contact2_name'] ?? '');
$contact2_phone = htmlspecialchars($user['contact2_mobile'] ?? '');
$contact2_relationship = htmlspecialchars($user['contact2_relationship'] ?? '');
$contact2_city = htmlspecialchars($user['contact2_city'] ?? '');

//Medical History
$allergies = htmlspecialchars($user['allergies'] ?? '');
$current_medications = htmlspecialchars($user['current_medications'] ?? '');
$medical_conditions = htmlspecialchars($user['medical_conditions'] ?? '');
$medical_history = htmlspecialchars($user['medical_history'] ?? '');
$surgeries = htmlspecialchars($user['surgeries'] ?? '');


$full_name = $first_name . ' ' . $last_name;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    // Sanitize input data
    $full_name = trim($_POST['full_name']);
    $mobile = trim($_POST['mobile']);
    $sex = $_POST['sex'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $blood_group = $_POST['blood_group'] ?? '';
    $occupation = trim($_POST['occupation']);
    $marital_status = $_POST['marital_status'] ?? '';
    $aadhar_number = trim($_POST['aadhar_number']);
    $address = trim($_POST['address']);
    $street = trim($_POST['street']);
    $city = trim($_POST['city']);
    $district = trim($_POST['district']);
    $state = trim($_POST['state']);

    // Contact Person 1
    $contact1_name = trim($_POST['contact1_name'] ?? '');
    $contact1_phone = trim($_POST['contact1_phone'] ?? '');
    $contact1_relationship = trim($_POST['contact1_relationship'] ?? '');
    $contact1_city = trim($_POST['contact1_city'] ?? '');

    // Contact Person 2
    $contact2_name = trim($_POST['contact2_name'] ?? '');
    $contact2_phone = trim($_POST['contact2_phone'] ?? '');
    $contact2_relationship = trim($_POST['contact2_relationship'] ?? '');
    $contact2_city = trim($_POST['contact2_city'] ?? '');
    
    //Medical history
    $allergies = trim($_POST['allergies'] ?? '');
    $current_medications = trim($_POST['current_medications'] ?? '');
    $medical_conditions = trim($_POST['medical_conditions'] ?? '');
    $medical_history = trim($_POST['medical_history'] ?? '');
    $surgeries = trim($_POST['surgeries'] ?? '');

    // Split full name properly
    $name_parts = preg_split('/\s+/', $full_name, 2);
    $first_name = $name_parts[0] ?? '';
    $last_name = $name_parts[1] ?? '';

    // Use prepared statements for updating
    $update_query = "UPDATE users SET 
        first_name = ?, 
        last_name = ?, 
        mobile = ?, 
        sex = ?, 
        dob = ?, 
        blood_group = ?, 
        occupation = ?, 
        marital_status = ?, 
        aadhar_number = ?, 
        address = ?, 
        street = ?, 
        city = ?, 
        district = ?, 
        state = ?, 
        contact1_name = ?, 
        contact1_mobile = ?, 
        contact1_relationship = ?, 
        contact1_city = ?, 
        contact2_name = ?, 
        contact2_mobile = ?, 
        contact2_relationship = ?, 
        contact2_city = ?,
        allergies = ?,
        current_medications = ?,
        medical_conditions = ?,
        medical_history = ?,
        surgeries = ?
        WHERE email = ?";

    $stmt = $link->prepare($update_query);
    $stmt->bind_param(
        "ssssssssssssssssssssssssssss",
        $first_name,
        $last_name,
        $mobile,
        $sex,
        $dob,
        $blood_group,
        $occupation,
        $marital_status,
        $aadhar_number,
        $address,
        $street,
        $city,
        $district,
        $state,
        $contact1_name,
        $contact1_phone,
        $contact1_relationship,
        $contact1_city,
        $contact2_name,
        $contact2_phone,
        $contact2_relationship,
        $contact2_city,$allergies,
        $current_medications,
        $medical_conditions,
        $medical_history,
        $surgeries,
        $email
    );

    if ($stmt->execute()) {
        echo "<script>alert('Profile updated successfully!'); window.location.href = 'patient_account_info.php';</script>";
    } else {
        echo "Error updating profile: " . $stmt->error;
    }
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


    <title>Sayhet Health Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            margin-bottom: 60px;
            background-color: #f0f8ff;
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
        .grid-item span {
            font-size: 16px;
            font-weight: bold;
            font-family: Arial, sans-serif;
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
    
            @media screen and (max-width: 767px) { /* For mobile screens */
                .desktop-message {
                    display: none; /* Hide desktop message */
                }
                .mobile-content {
                    display: block; /* Show mobile content */
         }
    }

.container {
            background: white;
            
            
            margin: 10px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .profile-pic-container {
    position: relative;
    display: inline-block;
    margin-left: 25px;
}

.profile-pic {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    cursor: pointer;
}

.edit-icon {
    position: absolute;
    bottom: 5px;
    right: 5px;
    background: #000;
    color: #fff;
    padding: 5px;
    border-radius: 50%;
    font-size: 12px;
    cursor: pointer;
}

        .input-field {
            width: 80%;
            padding: 8px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: center;
        }
        .info {
            display: flex;
            justify-content: space-around;
            margin: 10px 0;
        }
        .section {
            margin-top: 20px;
        }
        .accordion {
            width: 100%;
            border: none;
            text-align: left;
            background: white;
            padding: 10px;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ccc;
        }
        .accordion:hover {
            background: #f1f1f1;
        }
        .main {
      flex: 1;
      padding: 20px;
      background-color: #e8faff;
    }

    

   

    .logo {
      font-size: 1.5rem;
      font-weight: bold;
      color: #00796b;
    }

    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      transition: all 0.3s ease-in-out;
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

    .mobile-menu a {
      font-size: 1.5rem;
      text-decoration: none;
      color: black;
      font-weight: 500;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }

     
      .hamburger {
        display: flex;
      }
    }


    .profile-section {
      background-color: #d8f3f7;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 20px;
    }

    .profile-section h2 {
      font-size: 1.5rem;
      color: #00796b;
      margin-bottom: 10px;
    }

    .profile-card {
  display: flex;
  align-items: center;
  background-color: #fff;
  border-radius: 10px;
  padding: 20px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  margin-bottom: 20px;
  gap: 20px; /* Adds spacing between image and text */
}
.profile-card1 {
  display: flex;
  align-items: center;
  background-color: #fff;
  border-radius: 10px;
  padding: 10px;
  padding-inline: 20px;
  
  gap: 10px; /* Adds spacing between image and text */
}
.profile-card2 {
  
  align-items: center;
  background-color: #fff;
  border-radius: 10px;
  padding: 0px;
  padding-inline: 00px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  margin-bottom: 10px;
  gap: 10px; /* Adds spacing between image and text */
}

.profile-card img {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background-color: #e0e0e0;
  flex-shrink: 0; /* Ensures the image doesn’t shrink */
}

.profile-card div {
    padding: 10px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  flex: 1; /* Makes the text section take the remaining space */
}

.profile-card div h3 {
  font-size: 1.2rem;
  color: #333;
  margin: 0;
}

.profile-card div p {
  font-size: 1rem;
  color: #555;
  margin: 5px 0 0;
}


    .info-section {
      background-color: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .info-section h3 {
      font-size: 1.2rem;
      color: #00796b;
      margin-bottom: 10px;
    }

    .info-section table {
      width: 100%;
      border-collapse: collapse;
    }

    .info-section table th,
    .info-section table td {
      text-align: left;
      padding: 10px;
      font-size: 1rem;
      color: #333;
    }

    .info-section table th {
      width: 25%;
      color: #00796b;
    }

    .info-section table tr:nth-child(odd) {
      background-color: #f5f5f5;
    }

    .save-button {
      margin-top: 20px;
      text-align: center;
    }

    .save-button button {
      width: 100%;
      padding: 10px 20px;
      font-size: 1rem;
     background: #7DD1CF;
      color: #fff;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    
    .logout-button {
    display: flex;
    justify-content: center; /* Centers horizontally */
   
    
}

.logout-button button {
    width: 300px; /* Adjust width as needed */
    padding: 10px 20px;
    font-size: 1rem;
    background: red;
    color: #fff;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    text-align: center;
}


    .save-button button:hover {
      background-color: #005b4f;
    }
.container1 {
  display: flex;
  justify-content: space-between; /* Ensures space between left and right */
  align-items: center; /* Aligns content vertically */
  gap: 20px; /* Space between left and right content */
  padding: 0px;
  background-color: #f5f5f5;
  border-radius: 25px;
}

.left-content,
.right-content {
  flex: 1; /* Makes both sections take equal space */
  padding: 0px;
  
}

.left-content h2,
.right-content h2 {
  color: #00796b;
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
    
  
  
  <div class="container">
      <header>
        
      </header>
      
      <div class="container1">
  <div class="left-content">
   <div class="profile-pic-container">
    <form id="uploadForm" enctype="multipart/form-data">
        <input type="hidden" name="user_id" id="userId" value="<?php echo $userId; ?>">
        <label for="profilePicInput">
            <div class="profile-pic">
                <img id="profilePic" src="<?php echo $profile_picture; ?>" alt="User Avatar" class="profile-pic">
                <span class="edit-icon">✏️</span>
            </div>
        </label>
        <input type="file" id="profilePicInput" name="profile_pic" accept="image/*" style="display: none;">
    </form>
</div>

<script>
document.getElementById('profilePicInput').addEventListener('change', function() {
    let formData = new FormData();
    let fileInput = document.getElementById('profilePicInput');
    let userId = document.getElementById('userId').value;

    if (fileInput.files.length > 0) {
        formData.append("profile_pic", fileInput.files[0]);
        formData.append("user_id", userId);

        fetch(window.location.href, { // Send request to same page
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('profilePic').src = data.profile_picture + "?t=" + new Date().getTime(); // Update image dynamically
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    } else {
        alert("Please select a file.");
    }
});
</script>

  </div>
  <div class="right-content">
    <p><em>UID - 000<?php echo $Id; ?></em></p>
        
        <h2><?php echo $full_name; ?></h2> 
  </div>
</div>


      
        
        <div class="info">
            <?php
            
            $dobDate = new DateTime($dob);
            $today = new DateTime();
            $age = $today->diff($dobDate)->y;
            ?>

<p><strong>Age</strong> <br>  <?php echo $age; ?></p>
            <p><strong> Blood Group</strong> <br><?php echo $blood_group; ?></p>
            <p><strong>Gender</strong> <br><?php echo $sex; ?> </p>
        </div>
        
        
<h2>Account Information</h2>
      <form method="POST" action="patient_account_info"> 
        <div class="profile-card2">
            <div class="profile-card1">
                <div class="left-content">
                    <p><b>QR Code</b></p>
                </div>
                
                <div class="right-content" style="text-align:right;">
                    <a href="generate_qr.php?id=<?php echo $Id; ?>">

                      <img   src="media/qr-code.png" alt="Image Link" style="width: 30px; height: 30px; ">
                    </a>

                </div>
                
            </div>
            </div>
            
                
        <div class="profile-card2">
    <div class="profile-card1">
        <div class="left-content">
            <h3>Basic Info</h3>
        </div>

        <div class="right-content" style="text-align:right;">
            <a href="javascript:void(0);" onclick="toggleProfile()">
                <img id="toggleIcon" src="media/dropdown.png" alt="Image Link" style="width: 30px; height: 30px; transition: transform 0.3s;">
            </a>
        </div>
    </div>

    <div id="profileDetails" style="display: none;">
       <table >
    <tr>
        <th>Full Name</th>
        <td><input type="text" name="full_name" value="<?php echo $full_name; ?>"></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><input type="email" name="email" value="<?php echo $email; ?>"></td>
    </tr>
    <tr>
        <th>Mobile</th>
        <td><input type="text" name="mobile" value="<?php echo $mobile; ?>"></td>
    </tr>
    <tr>
        <th>Sex</th>
        <td>
            <select name="sex">
                <option value="Male" <?php if($sex == 'Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if($sex == 'Female') echo 'selected'; ?>>Female</option>
            </select>
        </td>
    </tr>
   
</table>

    </div>
</div>

<script>
function toggleProfile() {
    var details = document.getElementById("profileDetails");
    var icon = document.getElementById("toggleIcon");

    if (details.style.display === "none") {
        details.style.display = "block";
        icon.style.transform = "rotate(-90deg)"; // Rotate left
    } else {
        details.style.display = "none";
        icon.style.transform = "rotate(0deg)"; // Reset rotation
    }
}
</script>

        <div class="profile-card2">
    <div class="profile-card1">
        <div class="left-content">
            <h3>Personal Information</h3>
        </div>

        <div class="right-content" style="text-align:right;">
            <a href="javascript:void(0);" onclick="toggleProfile1()">
                <img id="toggleIcon1" src="media/dropdown.png" alt="Image Link" style="width: 30px; height: 30px; transition: transform 0.3s;">
            </a>
        </div>
    </div>

    <div id="profileDetails1" style="display: none;">
         
            
            <table>
                <tr>
                <th>Birthdate</th>
                <td><input type="date" name="dob" value="<?php echo $dob; ?>"></td>
                </tr>
                <tr>
                <th>Blood Group</th>
                <td>
                    <select name="blood_group">
                    <option value="A+" <?php if($blood_group == 'A+') echo 'selected'; ?>>A+</option>
                    <option value="A-" <?php if($blood_group == 'A-') echo 'selected'; ?>>A-</option>
                    <option value="B+" <?php if($blood_group == 'B+') echo 'selected'; ?>>B+</option>
                    <option value="B-" <?php if($blood_group == 'B-') echo 'selected'; ?>>B-</option>
                    <option value="O+" <?php if($blood_group == 'O+') echo 'selected'; ?>>O+</option>
                    <option value="O-" <?php if($blood_group == 'O-') echo 'selected'; ?>>O-</option>
                    <option value="AB+" <?php if($blood_group == 'AB+') echo 'selected'; ?>>AB+</option>
                    <option value="AB-" <?php if($blood_group == 'AB-') echo 'selected'; ?>>AB-</option>
                    </select>
                </td>
                </tr>
                <tr>
                <th>Occupation</th>
                <td><input type="text" name="occupation" value="<?php echo $occupation; ?>"></td>
                </tr>
                <tr>
                <th>Marital Status</th>
                <td>
                    <select name="marital_status">
                    <option value="Single" <?php if($marital_status == 'Single') echo 'selected'; ?>>Single</option>
                    <option value="Married" <?php if($marital_status == 'Married') echo 'selected'; ?>>Married</option>
                    </select>
                </td>
                </tr>
                <tr>
                <th>Aadhar Card No.</th>
                <td><input type="text" name="aadhar_number" value="<?php echo $aadhar_number; ?>"></td>
                </tr>
            </table>
           
    </div>
</div>

<script>
function toggleProfile1() {
    var details = document.getElementById("profileDetails1");
    var icon = document.getElementById("toggleIcon1");

    if (details.style.display === "none") {
        details.style.display = "block";
        icon.style.transform = "rotate(-90deg)"; // Rotate left
    } else {
        details.style.display = "none";
        icon.style.transform = "rotate(0deg)"; // Reset rotation
    }
}
</script>


    <div class="profile-card2">
    <div class="profile-card1">
        <div class="left-content">
            <h3>Address Book</h3>
        </div>

        <div class="right-content" style="text-align:right;">
            <a href="javascript:void(0);" onclick="toggleProfile2()">
                <img id="toggleIcon2" src="media/dropdown.png" alt="Image Link" style="width: 30px; height: 30px; transition: transform 0.3s;">
            </a>
        </div>
    </div>

    <div id="profileDetails2" style="display: none;">
        <table>
                <tr>
                <th>Address</th>
                <td><input type="text" name="address" value="<?php echo $address; ?>"></td>
                </tr>
                <tr>
                <th>Street</th>
                <td><input type="text" name="street" value="<?php echo $street; ?>"></td>
                </tr>
                <tr>
                <th>City</th>
                <td><input type="text" name="city" value="<?php echo $city; ?>"></td>
                </tr>
                <tr>
                <th>District</th>
                <td><input type="text" name="district" value="<?php echo $district; ?>"></td>
                </tr>
                <tr>
                <th>State/UT</th>
                <td><input type="text" name="state" value="<?php echo $state; ?>"></td>
                </tr>
            </table>
    </div>
</div>

<script>
function toggleProfile2() {
    var details = document.getElementById("profileDetails2");
    var icon = document.getElementById("toggleIcon2");

    if (details.style.display === "none") {
        details.style.display = "block";
        icon.style.transform = "rotate(-90deg)"; // Rotate left
    } else {
        details.style.display = "none";
        icon.style.transform = "rotate(0deg)"; // Reset rotation
    }
}
</script>

<div class="profile-card2">
    <div class="profile-card1">
        <div class="left-content">
            <h3>Emergency Contact</h3>
        </div>

        <div class="right-content" style="text-align:right;">
            <a href="javascript:void(0);" onclick="toggleProfile3()">
                <img id="toggleIcon3" src="media/dropdown.png" alt="Image Link" style="width: 30px; height: 30px; transition: transform 0.3s;">
            </a>
        </div>
    </div>

    <div id="profileDetails3" style="display: none;">
        <table>
            <tr>
                <h3>Contact Person 1 </h3> 
               
            </tr>
            <tr>
                
                <th>Name</th>
                <td><input type="text" name="contact1_name" value="<?php echo $contact1_name; ?>"></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><input type="tel" name="contact1_phone" value="<?php echo $contact1_phone; ?>"></td>
            </tr>
            <tr>
                <th>Relationship</th>
                <td><input type="text" name="contact1_relationship" value="<?php echo $contact1_relationship; ?>"></td>
            </tr>
            <tr>
                <th> City</th>
                <td><input type="text" name="contact1_city" value="<?php echo $contact1_city; ?>"></td>
            </tr>
            </table>
            <table>
             <tr>
                <h3>Contact Person 2 </h3> 
               
            </tr>
            
            <tr>
                <th>Name</th>
                <td><input type="text" name="contact2_name" value="<?php echo $contact2_name; ?>"></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><input type="tel" name="contact2_phone" value="<?php echo $contact2_phone; ?>"></td>
            </tr>
            <tr>
                <th>Relationship</th>
                <td><input type="text" name="contact2_relationship" value="<?php echo $contact2_relationship; ?>"></td>
            </tr>
            <tr>
                <th>City</th>
                <td><input type="text" name="contact2_city" value="<?php echo $contact2_city; ?>"></td>
            </tr>
        </table>

    </div>
</div>

<script>
function toggleProfile3() {
    var details = document.getElementById("profileDetails3");
    var icon = document.getElementById("toggleIcon3");

    if (details.style.display === "none") {
        details.style.display = "block";
        icon.style.transform = "rotate(-90deg)"; // Rotate left
    } else {
        details.style.display = "none";
        icon.style.transform = "rotate(0deg)"; // Reset rotation
    }
}
</script>





<div class="profile-card2">
    <div class="profile-card1">
        <div class="left-content">
            <h3>Medical Details</h3>
        </div>

        <div class="right-content" style="text-align:right;">
            <a href="javascript:void(0);" onclick="toggleProfile4()">
                <img id="toggleIcon4" src="media/dropdown.png" alt="Image Link" style="width: 30px; height: 30px; transition: transform 0.3s;">
            </a>
        </div>
    </div>

    <div id="medicalDetails" style="display: none;">
        <table>
            <tr>
                
                <th>Allergies</th>
                <td><input type="text" name="allergies" value="<?php echo $allergies; ?>"></td>
            </tr>
            <tr>
                <th>Current Medications</th>
                <td><input type="text" name="current_medications" value="<?php echo $current_medications; ?>"></td>
            </tr>
            <tr>
                <th>Medical Conditions</th>
                <td><input type="text" name="medical_conditions" value="<?php echo $medical_conditions; ?>"></td>
            </tr>
            <tr>
                <th>Medical History</th>
                <td><input type="text" name="medical_history" value="<?php echo $medical_history; ?>"></td>
            </tr>
            <tr>
                <th>Surgeries</th>
                <td><input type="text" name="surgeries" value="<?php echo $surgeries; ?>"></td>
            </tr>
            </table>

    </div>
</div>

<script>
function toggleProfile4() {
    var details = document.getElementById("medicalDetails");
    var icon = document.getElementById("toggleIcon4");

    if (details.style.display === "none") {
        details.style.display = "block";
        icon.style.transform = "rotate(-90deg)"; // Rotate left
    } else {
        details.style.display = "none";
        icon.style.transform = "rotate(0deg)"; // Reset rotation
    }
}
</script>

            

            

            <div class="save-button">
                <button type="submit" name="update">Save & Update</button>
            </div>
            
            

        </form>
    
    </main>
    </div>
  
    <form action="logout_user.php" method="post">
                <div class="logout-button">
                    <button type="submit" name="logout">Logout</button>
                </div>
            </form>
  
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
</body>
</html>
