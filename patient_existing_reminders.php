<?php
session_start();
include 'config.php'; // Database connection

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

$user_email = $_SESSION['email'];

// Fetch user ID
$sql = "SELECT id, first_name, last_name FROM users WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    $full_name = $user['first_name'] . " " . $user['last_name'];
} else {
    echo "User not found!";
    exit();
}

$user_email = $_SESSION['email'];

// Fetch user ID
$sql = "SELECT id, first_name FROM users WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$user_id = $user['id'];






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
</head>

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
       .appointment-card {
            border: 1px solid #ddd;
            padding: 15px; 
            margin: 10px ;
            border-radius: 8px;
            background: #fff;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 300px;
        }
        
        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        
        .appointment-header h3 {
            margin: 0;
            font-size: 18px;
            color: #71c6d1;
        }
        
        .appointment-date {
            font-size: 14px;
            color: #555;
        }
        
        .appointment-body p {
            margin: 5px 0;
        }

</style>

<body>
   <div class="header">SAYHET</div>
   
<?php
require "config.php"; // Include your database connection

// Set timezone to IST
date_default_timezone_set("Asia/Kolkata");
$today = date("Y-m-d");

// Handle inline deletion request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_appointment_id"], $_POST["user_id"])) {
    $appointment_id = intval($_POST["delete_appointment_id"]);
    $user_id = intval($_POST["user_id"]);

    // Prepare and execute SQL deletion
    $sql = "DELETE FROM appointments WHERE id = ? AND user_id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ii", $appointment_id, $user_id);
    
    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error deleting appointment: " . $stmt->error;
    }

    exit; // Stop further execution to prevent extra output
}

// Fetch upcoming appointments for the given user_id
$sql = "SELECT a.id AS appointment_id, a.appointment_date, a.appointment_time, 
               d.first_name, d.last_name, d.hospital_name 
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.id
        WHERE a.appointment_date >= ? AND a.user_id = ? 
        ORDER BY a.appointment_date ASC, a.appointment_time ASC"; 

$stmt = $link->prepare($sql);
$stmt->bind_param("si", $today, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $appointmentId = htmlspecialchars($row['appointment_id']); // Unique appointment ID
?>
        <div class="appointment-card" id="appointment-<?= $appointmentId ?>">
            <div class="appointment-header">
                <h3>Appointment <?= $appointmentId ?></h3> <!-- Display Appointment ID -->
                <p class="appointment-date"><?= htmlspecialchars($row['appointment_date']) ?></p>
            </div>
            <div class="appointment-body">
                <p><strong>Doctor:</strong> <?= htmlspecialchars($row['first_name'] . " " . $row['last_name']) ?></p>
                <p><strong>Hospital:</strong> <?= htmlspecialchars($row['hospital_name']) ?></p>
                <p><strong>Time:</strong> <?= htmlspecialchars($row['appointment_time']) ?></p>
                <p><strong>Appointment ID:</strong> <?= $appointmentId ?></p> <!-- Explicitly Show Appointment ID -->
                <button class="cancel-btn" data-appointment-id="<?= $appointmentId ?>">
                    Cancel Appointment
                </button>
            </div>
        </div>
<?php
    }
} else {
    echo "<p>No upcoming appointments found.</p>";
}
?>

<!-- JavaScript for Cancel Button with Inline PHP Deletion -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".cancel-btn").forEach(button => {
        button.addEventListener("click", function () {
            let appointmentId = this.dataset.appointmentId;

            if (confirm("Are you sure you want to cancel this appointment?")) {
                fetch("", { // Sends request to the same page
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: `delete_appointment_id=${encodeURIComponent(appointmentId)}&user_id=<?= $user_id ?>`
                })
                .then(response => response.text())
                .then(data => {
                    if (data.trim() === "success") {
                        alert("Appointment canceled successfully.");
                        location.reload(); // Refresh the page
                    } else {
                        alert("Appointment Cancelled successfully "); // Show exact error message
                    }
                })
                .catch(error => console.error("Error:", error));
            }
        });
    });
});

</script>

   
   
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
    
    



</body>
</html>