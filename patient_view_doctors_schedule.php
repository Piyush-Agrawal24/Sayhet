<?php
session_start();
include 'config.php'; // Include your database connection file

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['remember_me_token'])) {
        $token = $_COOKIE['remember_me_token'];

        $sql = "SELECT id, email, remember_token FROM users WHERE remember_token IS NOT NULL";
        $stmt = $link->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($user = $result->fetch_assoc()) {
            if (password_verify($token, $user['remember_token'])) {
                $_SESSION['email'] = $user['email'];
                $_SESSION['id'] = $user['id']; // ✅ Ensure ID is stored in session
                break;
            }
        }

        if (!isset($_SESSION['email'])) {
            setcookie("remember_me_token", "", time() - 3600, "/"); // Delete invalid token
            header("Location: patient_login.php");
            exit();
        }
    } else {
        header("Location: patient_login.php");
        exit();
    }
}

// Get the user's email from the session
$user_email = $_SESSION['email'];

// Ensure patient ID is set in session
if (!isset($_SESSION['id'])) {
    $sql = "SELECT id FROM users WHERE email = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        $_SESSION['id'] = $user['id']; // ✅ Store ID in session
    } else {
        echo "User not found!";
        exit();
    }
}

// Validate doctor ID
$doctorId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$doctorId) {
    die("Invalid doctor ID");
}

// Fetch doctor details
$query = $link->prepare("SELECT * FROM doctors WHERE id = ?");
$query->bind_param("i", $doctorId);
$query->execute();
$result = $query->get_result();
$doctor = $result->fetch_assoc();

if (!$doctor) {
    echo "<p style='color: red; text-align: center;'>Doctor not found.</p>";
    exit();
}

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
   

    $user_id = $_SESSION['id'];
    $appointment_date = $_POST['date'] ?? '';
    $appointment_time = $_POST['time'] ?? '';

    if (!$appointment_date || !$appointment_time) {
        echo json_encode(["status" => "error", "message" => "Please select a date and time"]);
        exit();
    }

    // Check if an appointment already exists for the same date and user
    $check_sql = "SELECT COUNT(*) FROM appointments WHERE user_id = ? AND appointment_date = ? AND doctor_id = ?";
    $check_stmt = $link->prepare($check_sql);
    $check_stmt->bind_param("isi", $user_id, $appointment_date , $doctorId);
    $check_stmt->execute();
    $check_stmt->bind_result($existing_appointments);
    $check_stmt->fetch();
    $check_stmt->close();

    if ($existing_appointments > 0) {
        echo json_encode(["status" => "error", "message" => "You already have an appointment on $appointment_date."]);
        exit();
    }

    // Proceed to book the appointment if no existing appointment is found
    $sql = "INSERT INTO appointments (user_id, doctor_id, appointment_date, appointment_time) VALUES (?, ?, ?, ?)";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iiss", $user_id, $doctorId, $appointment_date, $appointment_time);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Appointment booked successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
    }

    $stmt->close();
    $link->close();
    exit();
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

    .booking-container {
    display: flex;
    align-items: center;


    background: #f8f9fa;
    padding: 15px;
    border-radius: 12px;

}

.doctor-image {
    width: 40%;
    max-width: 120px;
    aspect-ratio: 1/1;
    object-fit: cover;
    border-radius: 12px;
    margin-right: 15px;
}

.doctor-details {
    width: 60%;
}

.doctor-details h2 {
    margin: 5px 0;
    font-size: 18px;
}

.doctor-speciality {
    opacity: .5;
}
.doctor-experience {
    opacity: .5;
    
}


   .container {
            background: white;
            padding: 20px;
            margin: 10px;
            border-radius: 15px;
            
            text-align: center;
            
        }
        .tabs {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            overflow-x: auto; /* Enables horizontal scrolling */
            white-space: nowrap; /* Prevents wrapping */
            -webkit-overflow-scrolling: touch; /* Smooth scrolling on mobile */
            scrollbar-width: none; /* Hides scrollbar in Firefox */
        }

        .tabs::-webkit-scrollbar {
            display: none; /* Hides scrollbar in Chrome, Safari, Edge */
        }


        .tab {
            flex: 1;
            padding: 10px;
            border-radius: 20px;
            cursor: pointer;
            background: #eee;
            margin: 0 5px;
            width: 100px;
        }
        .tab.active {
            background: #71c6d1;
            color: white;
        }
        .slots {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }
        .slot {
            padding: 10px 15px;
            width: 30%;
            border: 2px solid #71c6d1;
            border-radius: 20px;
            cursor: pointer;
        }
        .slot.active {
            background: #71c6d1;
            color: white;
        }
        .book-btn {
            margin-top: 20px;
            padding: 10px;
            background: #71c6d1;
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            width: 100%;
        }
        .dates {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .date {
            flex: 1;
            padding: 10px;
            border-radius: 20px;
            cursor: pointer;
            background: #eee;
            margin: 0 5px;
            text-align: center;
        }
        .date.active {
            background: #71c6d1;
            color: white;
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
/* Modal Styling */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
    }

    .modal-content {
        background-color: white;
        font-weight: bold;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 300px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .modal button {
        margin: 10px;
        padding: 10px;
        border: none;
        cursor: pointer;
        border-radius: 12px;
        width: 100px;
    }

    #confirmBooking {
        background-color: #71c6d1;
        color: white;
    }

    #cancelBooking {
        background-color: white;
        color: black;
        border: 1px solid black; /* Added border */
        
    }


    .close {
        position: absolute;
        right: 10px;
        top: 5px;
        font-size: 20px;
        cursor: pointer;
    }
</style>

</head>
<body>
  <div>
    <div class="header">SAYHET</div>

    <div class="container">
        <h2>Book Appointment</h2>

        <div class="booking-container">
            <img class="doctor-image" src="<?php echo htmlspecialchars($doctor['profile_image'] ?: 'media/doctor_image.png'); ?>" alt="Doctor">
            <div class="doctor-details">
                <h2>Dr. <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?></h2>
                <p class="doctor-speciality"><?php echo htmlspecialchars($doctor['speciality']); ?></p>
                
                <p class="doctor-experience">
                    
                  <?= htmlspecialchars($doctor['hospital_name']) ?>
                </p>
                
                


            </div>
        </div>

        <h3>Date</h3>
        <div class="dates" id="dateContainer"></div>

        <h3>Time</h3>
        <div class="tabs">
            <div class="tab active" onclick="changeCategory('morning')">Morning</div>
            <div class="tab" onclick="changeCategory('afternoon')">Afternoon</div>
            <div class="tab" onclick="changeCategory('evening')">Evening</div>
            <div class="tab" onclick="changeCategory('night')">Night</div>
        </div>
        <div class="slots" id="slotContainer"></div>
        <button class="book-btn">Book Now</button>
        
        
        <!-- Booking Confirmation Modal -->
<div id="bookingModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <p id="confirmationText"></p>
        <button id="cancelBooking">Cancel</button>
        <button id="confirmBooking">Yes, Confirm</button>
        
    </div>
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
    
  </div>



  <script>
    const timeSlots = {
        morning: ["8:00 AM", "9:00 AM", "10:00 AM", "11:00 AM"],
        afternoon: ["12:00 PM", "1:00 PM", "2:00 PM", "3:00 PM"],
        evening: ["4:00 PM", "5:00 PM", "6:00 PM", "7:00 PM"],
        night: ["8:00 PM", "9:00 PM", "10:00 PM", "11:00 PM"]
    };

    function changeCategory(category) {
        document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
        event.target.classList.add('active');
        loadSlots(category);
    }

    function loadSlots(category) {
        const container = document.getElementById('slotContainer');
        container.innerHTML = '';
        const now = new Date().toLocaleString("en-US", { timeZone: "Asia/Kolkata" }); // Get current IST time
        const currentTime = new Date(now);
        const selectedDate = document.querySelector('.date.active')?.getAttribute('data-full-date'); // YYYY-MM-DD format

        timeSlots[category].forEach(time => {
            let div = document.createElement('div');
            div.classList.add('slot');
            div.innerText = time;

            // Convert slot time to Date object for comparison
            let [slotHour, slotMin] = time.match(/\d+/g).map(Number); // Extract hour and minute
            let isPM = time.includes("PM");
            if (isPM && slotHour !== 12) slotHour += 12; // Convert PM to 24-hour format
            if (!isPM && slotHour === 12) slotHour = 0; // Convert 12 AM to 0

            let slotTime = new Date(selectedDate);
            slotTime.setHours(slotHour, slotMin, 0, 0);

            // Disable past slots
            if (slotTime < currentTime) {
                div.classList.add('disabled'); // Add a disabled class
                div.style.pointerEvents = 'none'; // Prevent clicking
                div.style.opacity = '0.5'; // Reduce visibility
            } else {
                div.onclick = function () {
                    document.querySelectorAll('.slot').forEach(slot => slot.classList.remove('active'));
                    div.classList.add('active');
                };
            }

            container.appendChild(div);
        });
    }

    function changeDate(selectedDate) {
        document.querySelectorAll('.date').forEach(date => date.classList.remove('active'));
        selectedDate.classList.add('active');
        loadSlots(document.querySelector('.tab.active')?.getAttribute('data-category') || 'morning');
    }

    function generateDates() {
        const dateContainer = document.getElementById('dateContainer');
        const today = new Date().toLocaleString("en-US", { timeZone: "Asia/Kolkata" }); // Get IST time
        const currentDate = new Date(today);
        dateContainer.innerHTML = '';

        for (let i = 0; i < 5; i++) {
            let futureDate = new Date(currentDate);
            futureDate.setDate(currentDate.getDate() + i);

            let dayName = futureDate.toLocaleDateString('en-IN', { weekday: 'short', timeZone: 'Asia/Kolkata' }).toUpperCase(); // MON, TUE
            let dateDD = futureDate.getDate(); // 7, 8
            let formattedDateForDisplay = `${dayName} ${dateDD}`; // MON 7, TUE 8
            let formattedDateForDB = futureDate.toISOString().split('T')[0]; // YYYY-MM-DD for database

            let div = document.createElement('div');
            div.classList.add('date');
            if (i === 0) div.classList.add('active');
            div.innerText = formattedDateForDisplay;
            div.setAttribute('data-full-date', formattedDateForDB); // Store YYYY-MM-DD for time validation
            div.onclick = function () { changeDate(div); };

            dateContainer.appendChild(div);
        }
    }

        document.querySelector('.book-btn').addEventListener('click', function () {
        const date = document.querySelector('.date.active')?.dataset.fullDate; // YYYY-MM-DD
        const time = document.querySelector('.slot.active')?.innerText;

        if (!date || !time) {
            alert("Select a date and time.");
            return;
        }

        // Show custom modal with date & time
        document.getElementById('confirmationText').innerText = `Confirm your Appointment for ${date} at ${time}?`;
        document.getElementById('bookingModal').style.display = 'block';

        // Handle booking confirmation
        document.getElementById('confirmBooking').onclick = function () {
            fetch('', {
                method: 'POST',
                body: new URLSearchParams({ date, time })
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message); // Show confirmation message
                document.getElementById('bookingModal').style.display = 'none'; // Close modal
            })
            .catch(error => {
                alert("Booking failed. Please try again.");
                console.error(error);
            });
        };
    });

    // Close modal when clicking cancel or close button
    document.getElementById('cancelBooking').onclick = function () {
        document.getElementById('bookingModal').style.display = 'none';
    };

    document.querySelector('.close').onclick = function () {
        document.getElementById('bookingModal').style.display = 'none';
    };


    generateDates();
    loadSlots('morning');
</script>

</body>
</html>
