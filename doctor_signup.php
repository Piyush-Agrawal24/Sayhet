<?php
include 'config.php'; // Database connection

$message = "";

$hospital_email = $_SESSION['email'];

// Fetch hospital names for the dropdown
$hospitalOptions = "";
$sql = "SELECT hospital_name FROM hospitals";
$result = $link->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $hospitalOptions .= "<option value='" . htmlspecialchars($row['hospital_name']) . "'>" . htmlspecialchars($row['hospital_name']) . "</option>";
    }
}

// Fetch unique specialties for the dropdown
$specialityOptions = "";
$sql = "SELECT DISTINCT speciality FROM doctors WHERE speciality IS NOT NULL AND speciality <> ''";
$result = $link->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $specialityOptions .= "<option value='" . htmlspecialchars($row['speciality']) . "'>" . htmlspecialchars($row['speciality']) . "</option>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($message)) {
        // Sanitize and validate inputs
        $first_name = htmlspecialchars(trim($_POST['first_name']));
        $last_name = htmlspecialchars(trim($_POST['last_name']));
        $dob = $_POST['dob'];
        $mobile = trim($_POST['mobile']);
        $sex = $_POST['sex'];
        $blood_group = $_POST['blood_group'];
        $mci_number = trim($_POST['mci_number']);
        $state_council = trim($_POST['state_council']);
        $ug_college = htmlspecialchars(trim($_POST['ug_college']));
        $pg_college = htmlspecialchars(trim($_POST['pg_college']));
        $degree = htmlspecialchars(trim($_POST['degree']));
        $experience = htmlspecialchars(trim($_POST['experience']));
        $speciality = htmlspecialchars(trim($_POST['speciality']));
        $other_speciality = isset($_POST['other_speciality']) ? htmlspecialchars(trim($_POST['other_speciality'])) : "";
        $hospital_name = htmlspecialchars(trim($_POST['hospital']));
        $other_hospital = isset($_POST['other_hospital']) ? htmlspecialchars(trim($_POST['other_hospital'])) : "";
        $location = htmlspecialchars(trim($_POST['location']));
        $city = htmlspecialchars(trim($_POST['city']));
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];
        $hospital_id = null; // Default to null
        
        // If "Other" is selected, use the manually entered specialty
        if ($speciality === "other" && !empty($other_speciality)) {
            $speciality = $other_speciality;
        }

        // If "Other" is selected, use the manually entered hospital name
        if ($hospital_name === "other" && !empty($other_hospital)) {
            $hospital_name = $other_hospital;

            // Check if hospital already exists
            $stmt = $link->prepare("SELECT id FROM hospitals WHERE hospital_name = ? AND city = ? AND location = ?");
            if ($stmt) {
                $stmt->bind_param("sss", $hospital_name, $city, $location);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($row = $result->fetch_assoc()) {
                    $hospital_id = $row['id']; // Existing hospital found
                }
                $stmt->close();
            }

            // If no existing hospital found, insert new hospital
            if (!$hospital_id) {
                $stmt = $link->prepare("INSERT INTO hospitals (hospital_name, city, location) VALUES (?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param("sss", $hospital_name, $city, $location);
                    if ($stmt->execute()) {
                        $hospital_id = $stmt->insert_id; // Get new hospital ID
                    }
                    $stmt->close();
                }
            }
        } else {
            // Fetch hospital_id, city & location from the hospitals table for the selected hospital
            $stmt = $link->prepare("SELECT id, city, location FROM hospitals WHERE hospital_name = ?");
            if ($stmt) {
                $stmt->bind_param("s", $hospital_name);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($row = $result->fetch_assoc()) {
                    $hospital_id = $row['id'];
                    $city = $row['city'];
                    $location = $row['location'];
                }
                $stmt->close();
            }
        }

        // Input Validations
        if (!preg_match("/^[a-zA-Z ]+$/", $first_name) || !preg_match("/^[a-zA-Z ]+$/", $last_name)) {
            $message = "Name can only contain letters and spaces!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email format!";
        } elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
            $message = "Invalid mobile number. Please enter a 10-digit number.";
        } elseif (!preg_match("/^[0-9a-zA-Z]+$/", $mci_number)) {
            $message = "Invalid MCI Number. Only alphanumeric characters allowed.";
        } else {
            // No password validation - User can enter any password

            // Hash password before storing
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Check if email or MCI number already exists
            $check_query = $link->prepare("SELECT email FROM doctors WHERE email = ? OR mci_number = ?");
            if ($check_query) {
                $check_query->bind_param("ss", $email, $mci_number);
                $check_query->execute();
                $check_query->store_result();

                if ($check_query->num_rows > 0) {
                    $message = "Doctor with this Email or MCI Number already exists.";
                } else {
                    $check_query->close();

                    // Insert new doctor record with hospital_id
                    $stmt = $link->prepare("INSERT INTO doctors (first_name, last_name, dob, mobile, sex, blood_group, mci_number, state_council, ug_college, pg_college, degree, experience,
                                            speciality, hospital_name, hospital_id, location, city, email, password) 
                                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                    if ($stmt) {
                        $stmt->bind_param("sssssssssssssssssss", $first_name, $last_name, $dob, $mobile, $sex, $blood_group, $mci_number, $state_council,
                                        $ug_college, $pg_college, $degree, $experience, $speciality, $hospital_name, $hospital_id, $location, $city, $email, $hashed_password);

                        if ($stmt->execute()) {
                            echo "<p>Signup successful!</p>";
                            echo "<script>setTimeout(function(){ window.location.href= 'hospital_dashboard.php'; }, 3000);</script>";
                            exit;
                        } else {
                            $message = "Error: " . $stmt->error;
                        }

                        $stmt->close();
                    } else {
                        $message = "Database error: Unable to prepare statement.";
                    }
                }
            }
        }
    }
}

$link->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Page</title>
    <link
        href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600&family=Open+Sans:wght@500&family=Poppins:wght@500;600&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Helvetica, Arial, sans-serif;
        }

        body {
           margin: 0;
            padding-top: 20px;
            font-family: Helvetica, Arial, sans-serif;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .container {
            background-color: rgb(227, 253, 253);
            max-width: 100%;
            margin: 50px ;
            padding: 30px;
            margin-top: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        /* Header */
        .header {
            background-color: rgb(227, 253, 253);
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
            color: rgb(0, 0, 0);
        }

        /* Navigation */
        .nav {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav a {
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            color: rgb(0, 0, 0);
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

        button {
            background: rgb(0, 0, 0);
            color: rgb(255, 255, 255);
            border: none;
            padding: 10px 20px;
            border-radius: 24px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        

        /* Button Animations */
        .nav button:hover {
            transform: scale(1.05);
            background: rgb(30, 30, 30);
        }

        .nav button:active {
            transform: scale(0.95);
        }

        /* Hamburger Menu */
        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            z-index: 1100;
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

        .mobile-menu a,
        .mobile-menu button {
            font-size: 1.5rem;
            text-decoration: none;
            color: black;
            font-weight: 500;
        }

        .mobile-menu button {
            background: black;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 24px;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        .mobile-menu button:hover {
            transform: scale(1.05);
        }

        .mobile-menu button:active {
            transform: scale(0.95);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav {
                display: none;
            }

            .hamburger {
                display: flex;
            }
            .hero h1 {
            font-size: 2rem;
            }
            
            .hero p {
            font-size: 1rem;
            }
            
            .features .feature {
            flex: 1 1 100%;
            }
            button {
            background: rgb(0, 0, 0);
            color: rgb(255, 255, 255);
            border: none;
            padding: 10px 20px;
            border-radius: 24px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
            }
        }

        h2 {
            font-size: 24px;
            font-weight: bold;
            color: navy;
        }

        h2 span {
            color: red;
            font-style: italic;
        }

        -color: #fff;
            padding: 15px;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-family: 'EB Garamond', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: black;
        }

        .form-group {
            width: 100%;
            margin: 10px 0;
            text-align: left;
        }

        .form-group label {
            font-size: 14px;
            font-weight: bold;
            color: black;
            display: block;
            margin-bottom: 5px;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .terms {
            margin-top: 10px;
            text-align: left;
            font-size: 14px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            background-color: #ff6b6b;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 15px;
            color: white;
            font-weight: bold;
        }

        .btn:hover {
            background-color: #ff4c4c;
        }

        @media (max-width: 768px) {
            .container {
                margin: 60px auto;
                padding: 15px;
                width: 90%;
            }

            
        }

        .message-box {
            text-align: center;
            color: white;
            background-color: red;
            padding: 10px;
            margin: 10px auto;
            width: 50%;
            border-radius: 5px;
            display: <?php echo ($message != "") ? 'block' : 'none'; ?>;
        }
    </style>
</head>
<body>

    

    <div class="container">
        <?php if ($message != ""): ?>
            <div id="message-box" class="message-box"><?php echo $message; ?></div>
        <?php endif; ?>

        <h2>Create A New<span> Doctor`s Account</span></h2>
        <form action="doctor_signup" method="POST">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" placeholder="First Name" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" placeholder="Last Name">
            </div>
            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob">
            </div>
            <div class="form-group">
                <label>Mobile No.</label>
                <input type="tel" name="mobile" required>
            </div>
            <div class="form-group">
                <label>Sex</label>
                <select name="sex">
                    <option value="">Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label>Blood Group</label>
                <select name="blood_group">
                    <option value="">Blood type</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                </select>
            </div>
            <div class="form-group">
                <label>MCI Number</label>
                <input type="text" name="mci_number" placeholder="MCI Number" required>
            </div>
            <div class="form-group">
                <label>State Council</label>
                <input type="text" name="state_council" placeholder="State Council">
            </div>
            <div class="form-group">
                <label>UG College</label>
                <input type="text" name="ug_college" placeholder="UG College name">
            </div>
            <div class="form-group">
                <label>PG College</label>
                <input type="text" name="pg_college" placeholder="PG College name">
            </div>
            <div class="form-group">
                <label>Degree</label>
                <input type="text" name="degree" placeholder="Degree eg- MBBS">
            </div>
            <div class="form-group">
                <label>Experience</label>
                <input type="text" name="experience" placeholder="Experience eg- 2yrs">
            </div>
            <div class="form-group">
                <label for="speciality">Speciality:</label>
                <select id="speciality" name="speciality" required onchange="toggleOtherSpeciality(this)">
                    <option value="">Select Speciality</option>
                    <?php echo $specialityOptions; ?>
                    <option value="other">Other (Enter Manually)</option>
                </select>
                <input type="text" id="other_speciality" name="other_speciality" placeholder="Eg.: General Physician, Diabities etc..." style="display: none;">
            </div>
            <div class="form-group">
                <label for="hospital">Hospital Name:</label>
                <select id="hospital" name="hospital" required onchange="fetchHospitalDetails(this)">
                    <option value="">Select Hospital</option>
                    <?php echo $hospitalOptions; ?>
                    <option value="other">Other (Enter Manually)</option>
                </select>
                <input type="text" id="other_hospital" name="other_hospital" placeholder="Enter Hospital Name" style="display: none;">
            </div>
            <div class="form-group">
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" required>
            </div>
            <div class="form-group">
                <label for="city">City:</label>
                <input type="text" id="city" name="city" required>
            </div>
            <input type="hidden" id="hospital_id" name="hospital_id">
            <div class="form-group">
                <label>Email ID</label>
                <input type="email" name="email" placeholder="abc123@email.com" required>
                <span id="emailError" style="color: red; display: none;">Invalid email format</span>
            </div>
            
            <script>
            document.querySelector('input[name="email"]').addEventListener('input', function() {
                let emailField = this;
                let emailError = document.getElementById('emailError');
                let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            
                if (!emailPattern.test(emailField.value)) {
                    emailError.style.display = "inline";
                } else {
                    emailError.style.display = "none";
                }
            });
            </script>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create a password" required>
            </div>
            <div class="terms">
                <input type="checkbox" name="terms"> I agree to Terms of Use & Privacy Policy.
            </div>
            <button class="btn" type="submit">Save & Create</button>

        </form>
    </div>

    <script>
    function toggleMenu() {
        document.querySelector(".mobile-menu").classList.toggle("active");
        document.querySelector(".hamburger").classList.toggle("active");
    }

    // Remove the message box after 3 seconds
    setTimeout(function() {
        var messageBox = document.getElementById("message-box");
        if (messageBox) {
            messageBox.remove(); // Completely removes the element from the DOM
        }
    }, 3000);
    
    function fetchHospitalDetails(select) {
        let hospitalName = select.value;
        let otherInput = document.getElementById("other_hospital");
        let cityInput = document.getElementById("city");
        let locationInput = document.getElementById("location");
        let hospitalIdInput = document.getElementById("hospital_id");
    
        if (hospitalName === "other") {
            otherInput.style.display = "block";
            otherInput.required = true;
            cityInput.value = "";
            locationInput.value = "";
            hospitalIdInput.value = "";
            cityInput.readOnly = false;
            locationInput.readOnly = false;
        } else {
            otherInput.style.display = "none";
            otherInput.required = false;
    
            // Fetch hospital details including hospital_id
            fetch("fetch_hospital_details", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                },
                body: "hospital_name=" + encodeURIComponent(hospitalName)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    cityInput.value = data.city;
                    locationInput.value = data.location;
                    hospitalIdInput.value = data.hospital_id; // Store hospital_id
                } else {
                    cityInput.value = "";
                    locationInput.value = "";
                    hospitalIdInput.value = "";
                }
                cityInput.readOnly = false;  // Allow editing if needed
                locationInput.readOnly = false;
            })
            .catch(error => console.error("Error fetching hospital details:", error));
        }
    }
    
    function toggleOtherSpeciality(select) {
        var otherInput = document.getElementById("other_speciality");
    
        if (select.value === "other") {
            otherInput.style.display = "block";
            otherInput.required = true;
        } else {
            otherInput.style.display = "none";
            otherInput.required = false;
        }
    }

</script>

</body>
</html>
