<?php

include 'config.php';

if (!isset($_GET['id'])) {
    die("Invalid access!");
}

$id = intval($_GET['id']); // Sanitize the ID from URL

// Fetch user data securely
$stmt = $link->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Error fetching user data: " . $stmt->error);
}

$user = $result->fetch_assoc();
if (!$user) {
    die("User not found!");
}

$profile_picture = !empty($user['profile_picture']) ? $user['profile_picture'] : 'media/student.png';
$full_name = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);
$mobile = htmlspecialchars($user['mobile']);
$sex = htmlspecialchars($user['sex']);
$dob = htmlspecialchars($user['dob']);
$blood_group = htmlspecialchars($user['blood_group']);
$occupation = htmlspecialchars($user['occupation']);
$marital_status = htmlspecialchars($user['marital_status']);
$aadhar_number = htmlspecialchars($user['aadhar_number']);
$address = htmlspecialchars($user['address']);
$street = htmlspecialchars($user['street']);
$city = htmlspecialchars($user['city']);
$district = htmlspecialchars($user['district']);
$state = htmlspecialchars($user['state']);

// Contact Person 1
$contact1_name = htmlspecialchars($user['contact1_name']);
$contact1_phone = htmlspecialchars($user['contact1_mobile']);
$contact1_relationship = htmlspecialchars($user['contact1_relationship']);
$contact1_city = htmlspecialchars($user['contact1_city']);

// Contact Person 2
$contact2_name = htmlspecialchars($user['contact2_name']);
$contact2_phone = htmlspecialchars($user['contact2_mobile']);
$contact2_relationship = htmlspecialchars($user['contact2_relationship']);
$contact2_city = htmlspecialchars($user['contact2_city']);

$allergy = htmlspecialchars($user['allergies']);
$current_medications = htmlspecialchars($user['current_medications']);
$medical_conditions = htmlspecialchars($user['medical_conditions']);
$medical_history = htmlspecialchars($user['medical_history']);
$surgeries = htmlspecialchars($user['surgeries']);



   
   
   

    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: ;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            width:80%;
            margin: 20px;
            
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            
             object-fit: cover;
            margin: 20px;
        }
        h2, h3 {
            color: #333;
            text-align: center;
            font-weight: bold;
            
        }
        .info {
            text-align: left;
            margin-bottom: 10px;
        }
        .info strong {
            display: inline-block;
            width: 120px;
            color: #555;
        }
        .section {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        .no-data {
            color: #999;
            font-style: italic;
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
    </style>
</head>
<body>
<div class="header">SAYHET</div>
<div class="container">
    <h2>User Emergency Contact Info</h2>
    <img src="<?php echo $profile_picture; ?>" alt="Profile Picture">
    
    <div class="section">
        <div class="info"><strong>Name:</strong> <?php echo $full_name ?: '<span class="no-data">N/A</span>'; ?></div>
        <div class="info"><strong>Mobile:</strong> <?php echo $mobile ?: '<span class="no-data">N/A</span>'; ?></div>
        <div class="info"><strong>Gender:</strong> <?php echo $sex ?: '<span class="no-data">N/A</span>'; ?></div>
           <div class="info">
    <strong>Age:</strong> 
    <?php 
        if (!empty($dob)) {
            $birthDate = new DateTime($dob);
            $today = new DateTime();
            $age = $today->diff($birthDate)->y;
            echo $age . " years";
        } else {
            echo '<span class="no-data">N/A</span>';
        }
    ?>
</div>

         <div class="info"><strong>Date of Birth:</strong> <?php echo $dob ?: '<span class="no-data">N/A</span>'; ?></div>
        <div class="info"><strong>Blood Group:</strong> <?php echo $blood_group ?: '<span class="no-data">N/A</span>'; ?></div>
        <div class="info"><strong>Occupation:</strong> <?php echo $occupation ?: '<span class="no-data">N/A</span>'; ?></div>
        <div class="info"><strong>Marital Status:</strong> <?php echo $marital_status ?: '<span class="no-data">N/A</span>'; ?></div>
        <div class="info"><strong>Aadhar Number:</strong> <?php echo $aadhar_number ?: '<span class="no-data">N/A</span>'; ?></div>
    </div>

    <h3>Address</h3>
    <div class="section">
        <div class="info"><strong>Street:</strong> <?php echo $street ?: '<span class="no-data">N/A</span>'; ?></div>
        <div class="info"><strong>City:</strong> <?php echo $city ?: '<span class="no-data">N/A</span>'; ?></div>
        <div class="info"><strong>District:</strong> <?php echo $district ?: '<span class="no-data">N/A</span>'; ?></div>
        <div class="info"><strong>State:</strong> <?php echo $state ?: '<span class="no-data">N/A</span>'; ?></div>
    </div>

    <h3>Emergency Contact 1</h3>
<div class="section">
    <div class="info"><strong>Name:</strong> <?php echo $contact1_name ?: '<span class="no-data">N/A</span>'; ?></div>
    <div class="info"><strong>Phone:</strong> 
        <?php 
        if (!empty($contact1_phone)) {
            echo '<a href="tel:' . $contact1_phone . '">' . $contact1_phone . '</a>';
        } else {
            echo '<span class="no-data">N/A</span>';
        }
        ?>
    </div>
    <div class="info"><strong>Relationship:</strong> <?php echo $contact1_relationship ?: '<span class="no-data">N/A</span>'; ?></div>
    <div class="info"><strong>City:</strong> <?php echo $contact1_city ?: '<span class="no-data">N/A</span>'; ?></div>
</div>

<h3>Emergency Contact 2</h3>
<div class="section">
    <div class="info"><strong>Name:</strong> <?php echo $contact2_name ?: '<span class="no-data">N/A</span>'; ?></div>
    <div class="info"><strong>Phone:</strong> 
        <?php 
        if (!empty($contact2_phone)) {
            echo '<a href="tel:' . $contact2_phone . '">' . $contact2_phone . '</a>';
        } else {
            echo '<span class="no-data">N/A</span>';
        }
        ?>
    </div>
    <div class="info"><strong>Relationship:</strong> <?php echo $contact2_relationship ?: '<span class="no-data">N/A</span>'; ?></div>
    <div class="info"><strong>City:</strong> <?php echo $contact2_city ?: '<span class="no-data">N/A</span>'; ?></div>
</div>

<h3>Medical Information</h3>
<div class="section">
    <div class="info"><strong>Allergies:</strong> <?php echo $allergy ?: '<span class="no-data">N/A</span>'; ?></div>
     <div class="info"><strong>Current Medication:</strong> <?php echo $current_medications ?: '<span class="no-data">N/A</span>'; ?></div>
      <div class="info"><strong>Medical Conditions:</strong> <?php echo $medical_conditions ?: '<span class="no-data">N/A</span>'; ?></div>
       <div class="info"><strong>Medical History:</strong> <?php echo $medical_history ?: '<span class="no-data">N/A</span>'; ?></div>
       <div class="info"><strong>Medical Surgeries:</strong> <?php echo $medical_history ?: '<span class="no-data">N/A</span>'; ?></div>
   
</div>

    <p>www.sayhet.com</p>
</div>

</body>
</html>
