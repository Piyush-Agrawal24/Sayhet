<?php
session_start();
include 'config.php'; // Include your database connection file

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    // Check if the remember_me_token cookie exists
    if (isset($_COOKIE['remember_me_token'])) {
        $token = $_COOKIE['remember_me_token'];

        // Verify the token in the database
        $sql = "SELECT email FROM users WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $token); // Token is stored as-is
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['email'] = $user['email']; // Log in the user
        } else {
            // If the token doesn't match, redirect to login
            header("Location: patient_login.php");
            exit();
        }
    } else {
        // Redirect to login if no session or cookie
        header("Location: patient_login.php");
        exit();
    }
}
$user_email = $_SESSION['email'];
$sql = "SELECT first_name, last_name FROM users WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// List of predefined specialties with corresponding icons
$all_specialties = [
    "Dentist" => "media/hospital.png",
    "Cardiologist" => "media/hospital.png",
    "Dermatologist" => "media/hospital.png",
    "Endocrinologist" => "media/hospital.png",
    "Gastroenterologist" => "media/hospital.png",
    "General Physician" => "media/hospital.png",
    "General Surgeon" => "media/hospital.png",
    "Neurosurgeon" => "media/hospital.png",
    "Oncologist" => "media/hospital.png",
    "Orthopedic" => "media/hospital.png",
    "Ophthalmologist" => "media/hospital.png",
    "Pediatrician" => "media/hospital.png",
    "Psychiatrist" => "media/hospital.png",
    "Radiologist" => "media/hospital.png",
    "Urologist" => "media/hospital.png"
];


// Fetch unique specialties from the `doctors` table
$speciality_query = "SELECT DISTINCT speciality FROM doctors";
$speciality_result = $link->query($speciality_query);

$dynamic_specialties = [];
while ($row = $speciality_result->fetch_assoc()) {
    $speciality_name = $row['speciality'];
    $dynamic_specialties[$speciality_name] = $all_specialties[$speciality_name] ?? "default.png";
}

// Merge predefined and dynamic specialties
$final_specialties = array_merge($dynamic_specialties, $all_specialties);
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

    .logo img {
        height: 50px;
        border-radius:20px;
    }

    .profile-section {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .profile-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    .user-name {
        font-weight: bold;
        font-size:auto;
    }
    
    .profile-section {
        position: relative;
        display: flex;
        align-items: center;
    }

    .profile-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        margin-left: 10px;
    }

    .profile-dropdown {
        position: relative;
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        top: 50px;
        right: 0;
        background: white;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 5px;
        overflow: hidden;
        width: 120px;
    }

    .dropdown-menu a {
        display: block;
        padding: 10px;
        color: black;
        text-decoration: none;
        transition: 0.3s;
    }

    .dropdown-menu a:hover {
        background: #f0f0f0;
    }
    
    .search-bar {
        text-align: center;
        margin-bottom: 10px;
        width: 90%;
    }
    .search-bar input {
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 16px;
    }
    #specialities {
        display: grid;
        grid-template-columns: repeat(2, 1fr); /* Two columns */
        gap: 20px;
        padding: 10px;
        justify-content: center;
    }
    
    .speciality-wrapper {
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    .speciality-card {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        padding: 10px;
    }
    
    .speciality-card img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
    }
    
    .speciality-name {
        font-size: 14px;
        font-weight: bold;
        margin-top: 8px;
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

</style>
</head>
<body>
    <div class="container">
        
        <div class="header">SAYHET</div>
        
        <div style="padding:20px">
            
            <h2>Book an Appointment</h2>
        <div class="search-bar">
            
            <input type="text" id="searchBar" placeholder="Search by doctor, specialty, or hospital...">
        </div>

        <h2>Search By Categories</h2>
        <section id="specialities">
            <?php foreach ($final_specialties as $speciality => $icon): ?>
                <div class="speciality-wrapper">
                    <div class="speciality-card" 
                         onclick="window.location.href='patient_view_doctors_list.php?speciality=<?php echo urlencode($speciality); ?>'">
                        <img src="<?php echo $icon; ?>" alt="<?php echo $speciality; ?>">
                    </div>
                    <p class="speciality-name"><?php echo $speciality; ?></p>
                </div>
            <?php endforeach; ?>
        </section>
    </div>
    </div>
    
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
            <a href="patient_emergency_qr.php">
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
    
    <script>
        function toggleDropdown() {
            var dropdown = document.getElementById("dropdownMenu");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }
    
        // Close dropdown when clicking outside
        document.addEventListener("click", function(event) {
            var dropdown = document.getElementById("dropdownMenu");
            var profileIcon = document.querySelector(".profile-icon");
            if (!profileIcon.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.style.display = "none";
            }
        });
        
    </script>
</body>
</html>
