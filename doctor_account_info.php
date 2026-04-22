<?php
session_start();
include 'config.php';  // Include database connection

if (!isset($_SESSION['email'])) {
    die("Unauthorized access!");
}

$email = $_SESSION['email'];

// Fetch user data securely
$stmt = $link->prepare("SELECT * FROM doctors WHERE email = ?");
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

// for avataar
$profile_picture = !empty($user['profile_picture']) ? $user['profile_picture'] : 'media/doctor.png';

if (isset($_POST['update'])) {
    // Handle file upload
    if (!empty($_FILES['profile_picture']['name'])) {
        $target_dir = "uploads/"; // Folder to store images
        $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Validate file type
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
                $profile_picture = $target_file;
            } else {
                echo "<script>alert('Error uploading image');</script>";
            }
        } else {
            echo "<script>alert('Invalid file format! Only JPG, JPEG, PNG, and GIF allowed.');</script>";
        }
    }

    // Update database with new profile picture
    $update_query = "UPDATE doctors SET profile_picture='$profile_picture' WHERE email='$email'";
    mysqli_query($link, $update_query);
}



// Assign values securely
$first_name = htmlspecialchars($user['first_name']);
$last_name = htmlspecialchars($user['last_name']);
$dob = htmlspecialchars($user['dob']);
$mobile = htmlspecialchars($user['mobile']);
$sex = htmlspecialchars($user['sex']);
$blood_group = htmlspecialchars($user['blood_group']);
$mci_number = htmlspecialchars($user['mci_number']);
$state_council = htmlspecialchars($user['$state_council']);
$ug_college = htmlspecialchars($user['ug_college']);
$pg_college = htmlspecialchars($user['pg_college']);
$degree = htmlspecialchars($user['degree']);
$experience = htmlspecialchars($user['experience']);
$speciality = htmlspecialchars($user['speciality']);
$hospital_name = htmlspecialchars($user['hospital_name']);
$location = htmlspecialchars($user['location']);
$city = htmlspecialchars($user['city']);

$full_name = $first_name . ' ' . $last_name;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    // Sanitize input data
    $full_name = trim($_POST['full_name']);
    $dob = $_POST['dob'];
    $mobile = trim($_POST['mobile']);
    $sex = $_POST['sex'];
    $blood_group = $_POST['blood_group'];
    $mci_number = $_POST['mci_number'];
    $state_council = $_POST['state_council'];
    $ug_college = $_POST['ug_college'];
    $pg_college = $_POST['pg_college'];
    $degree = $_POST['degree'];
    $experience = $_POST['experience'];
    $speciality = $_POST['speciality'];
    $hospital_name = $_POST['hospital_name'];
    $location = $_POST['location'];
    $city = trim($_POST['city']);

    // Split full name properly
    $name_parts = preg_split('/\s+/', $full_name, 2);
    $first_name = $name_parts[0] ?? '';
    $last_name = $name_parts[1] ?? '';

    // Use prepared statements for updating
    $update_query = "UPDATE users SET 
        first_name = ?, 
        last_name = ?, 
        dob = ?, 
        mobile = ?, 
        sex = ?, 
        blood_group = ?, 
        mci_number = ?, 
        state_council = ?, 
        ug_college = ?, 
        pg_college = ?, 
        degree = ?,
        experience = ?, 
        speciality = ?,
        hospital_name = ?, 
        location = ?,
        city = ?
        WHERE email = ?";

    $stmt = $link->prepare($update_query);
    $stmt->bind_param(
        "ssssssssssssssss",
        $first_name,
        $last_name,
        $dob,
        $mobile,
        $sex,
        $mci_number,
        $state_council,
        $ug_college,
        $pg_college,
        $degree,
        $experience,
        $speciality,
        $hospital_name,
        $location,
        $city,
        $email
    );

    if ($stmt->execute()) {
        echo "<script>alert('Profile updated successfully!'); window.location.href = 'doctor_account_info.php';</script>";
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
  <title>Medical Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
   <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
<style>

</style>
</head>
<body>
    <div class="container">
    
        <header>
            <div class="header-container">
            <div class="logo">
                <img src="media/logo.png" alt="Logo">
            </div>
            <div class="profile-section">
                <?php 
                $hour = date("H");
                if ($hour < 12) {
                    $greeting = "Good morning";
                } elseif ($hour < 18) {
                    $greeting = "Good afternoon";
                } else {
                    $greeting = "Good evening";
                }
                ?>
                <span class="user-name"><?php echo $greeting . ', ' . htmlspecialchars($user['first_name']) . '!'; ?></span>
        
                <div class="profile-dropdown">
                    <img src="media/doctor.png" alt="Profile" class="profile-icon" onclick="toggleDropdown()">
                </div>
            </div>
        </div>
        </header>
        
        <div class="main">
              <aside class="sidebar">
                <nav>
                  <div class="menu-section">
                    <ul>
                      <li><a href="doctor_dashboard.php">Home</a></li>
                      <li><a href="logout.php">Logout</a></li>
                    </ul>
                  </div>
                </nav>
              </aside>
        </div>
        
        <main class="main">
          <header>
            <h1>Account <span style="color: red;">Information</span></h1>
          </header>
    
          <form method="POST" action="doctor_account_info"> 
            <section class="profile-section">
                <h2>My Profile</h2>
                <div class="profile-card">
                    <img src="<?php echo $profile_picture; ?>" alt="User Avatar" class="profile-icon">
                    <div>
                    <h3><input type="text" name="full_name" value="<?php echo $full_name; ?>"></h3>
                    <p><input type="email" name="email" value="<?php echo $email; ?>"></p>
                    <p><input type="text" name="mobile" value="<?php echo $mobile; ?>"></p>
                    <p>
                        <select name="sex">
                            <option value="Male" <?php if($sex == 'Male') echo 'selected'; ?>>Male</option>
                            <option value="Female" <?php if($sex == 'Female') echo 'selected'; ?>>Female</option>
                        </select>
                    </p>
                    </div>
                </div>
                </section>
    
                <section class="info-section">
                <h3>Personal Information</h3>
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
                    <th>MCI Number</th>
                    <td><input type="text" name="mci_number" value="<?php echo $mci_number; ?>"></td>
                    </tr>
                    <tr>
                    <th>State Council</th>
                    <td><input type="text" name="state_council" value="<?php echo $state_council; ?>"></td>
                    </tr>
                    <tr>
                    <th>UG College</th>
                    <td><input type="text" name="ug_college" value="<?php echo $ug_college; ?>"></td>
                    </tr>
                    <tr>
                    <th>PG College</th>
                    <td><input type="text" name="pg_college" value="<?php echo $pg_college; ?>"></td>
                    </tr>
                    <tr>
                    <th>Degree</th>
                    <td><input type="text" name="degree" value="<?php echo $degree; ?>"></td>
                    </tr>
                    <tr>
                    <th>Experience</th>
                    <td><input type="text" name="experience" value="<?php echo $experience; ?>"></td>
                    </tr>
                    <tr>
                    <th>Speciality</th>
                    <td><input type="text" name="speciality" value="<?php echo $speciality; ?>"></td>
                    </tr>
                    <tr>
                    <th>Hospital Name</th>
                    <td><input type="text" name="hospital_name" value="<?php echo $hospital_name; ?>"></td>
                    </tr>
                </table>
                </section>
    
                <section class="info-section">
                <h3>Address Book</h3>
                <table>
                    <tr>
                    <th>Location</th>
                    <td><input type="text" name="location" value="<?php echo $location; ?>"></td>
                    </tr>
                    <tr>
                    <th>City</th>
                    <td><input type="text" name="city" value="<?php echo $city; ?>"></td>
                    </tr>
                </table>
                </section>
    
                <div class="save-button">
                    <button type="submit" name="update">Save & Update</button>
                </div>
            </form>

        </main>
    </div>
</body>
</head>