<?php
session_start();
include 'config.php'; // Include database connection

// Show all errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ensure the doctor is logged in
if (!isset($_SESSION['email'])) {
    if (isset($_COOKIE['hospital_remember_me_token'])) {
        $token = $_COOKIE['hospital_remember_me_token'];

        // Verify the token in the database
        $sql = "SELECT email FROM hospitals WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        if (!$stmt) {
            die("Error preparing statement: " . $link->error);
        }
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $hospital = $result->fetch_assoc();
            $_SESSION['email'] = $hospital['email'];
        } else {
            header("Location: hospital_login.php");
            exit();
        }
    } else {
        header("Location: hospital_login.php");
        exit();
    }
}

// Get the hospital's email from session
$hospital_email = $_SESSION['email'];

// Fetch hospital details from database
$sql = "SELECT hospital_name, location, phone, doctors, timings, facilities, pharmacy_available, staff_count, city, district, state, created_at, email 
        FROM hospitals WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $hospital_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $hospital = $result->fetch_assoc();
} else {
    die("<p style='color: red; text-align: center;'>Hospital not found!</p>");
}

// Save updated data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST as $key => $value) {
        $_POST[$key] = $link->real_escape_string($value);
    }

    $update_sql = "UPDATE hospitals SET 
        hospital_name = '{$_POST['hospital_name']}', 
        location = '{$_POST['location']}',
        phone = '{$_POST['phone']}',
       
        timings = '{$_POST['timings']}',
        facilities = '{$_POST['facilities']}',
        pharmacy_available = '{$_POST['pharmacy_available']}',
        
        city = '{$_POST['city']}',
        district = '{$_POST['district']}',
        state = '{$_POST['state']}'
       
        WHERE email = '$hospital_email'";

    if ($link->query($update_sql) === TRUE) {
        echo "<p style='color: green; text-align: center;'>Hospital details updated successfully!</p>";
        
        // Refresh data after update
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $hospital_email);
        $stmt->execute();
        $result = $stmt->get_result();
        $hospital = $result->fetch_assoc();
    } else {
        echo "<p style='color: red; text-align: center;'>Error updating record: " . $link->error . "</p>";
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
        margin-left: 250px;
        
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

table {
            width: 100%;
            margin:auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #71c6d1;
            color: white;
            width: 30%;
        }
        td input {
            width: 100%;
            padding: 8px;
            border: none;
            background: transparent;
        }
        input:focus {
            background: #e8f0fe;
            outline: none;
        }
        .save-btn {
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
            font-size: 16px;
        .save-btn:hover {
            background-color: #218838;
        }
        .add-staff-btn {
    display: inline-block;
    background-color: #28A745;
    color: white;
    padding: 8px 15px;
    margin-bottom: 10px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}

.add-staff-btn:hover {
    background-color: #218838;
}

.add-doctor-btn {
    display: inline-block;
    background-color: #007BFF;
    color: white;
    padding: 8px 15px;
    margin-bottom: 10px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}

.add-doctor-btn:hover {
    background-color: #0056b3;
}


  </style>
</head>
<body>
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
        <span class="user-name"><?php echo $greeting . ', Admin !'; ?></span>
    </div>

    <div class="profile-section">
        <div class="profile-dropdown">
            <img src="media/hospital.png" 
             alt="Profile" 
             class="profile-icon" 
             onclick="toggleDropdown()">

            <div class="dropdown-menu" id="dropdownMenu">
                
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
    <li class="menu-item active" data-page="profile">
         Profile
    </li>
     <li class="menu-item" data-page="doctors">
        Doctors
    </li>
    <li class="menu-item" data-page="staff">
   Staff
    </li>
   
   
</ul>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </aside>
    
    
    
   <div class="content">
    <div id="profile" class="page active">
        <h3><?php echo htmlspecialchars($hospital['hospital_name']); ?></h3>

        <form method="post">
            <table>
                <?php
                $fields = [
                    'hospital_name' => 'Hospital Name',
                    'location' => 'Location',
                    'phone' => 'Phone',
                    
                    'timings' => 'Timings',
                    'facilities' => 'Facilities',
                    'pharmacy_available' => 'Pharmacy Available',
                    'city' => 'City',
                    'district' => 'District',
                    'state' => 'State',
                   
                ];

                foreach ($fields as $key => $label) {
                    $value = isset($hospital[$key]) ? htmlspecialchars($hospital[$key]) : '';
                    echo "<tr>
                            <th>{$label}</th>
                            <td><input type='text' name='{$key}' value='{$value}'></td>
                          </tr>";
                }
                ?>
                <tr>
                    <th>Email</th>
                    <td><input type="text" value="<?php echo htmlspecialchars($hospital['email']); ?>" disabled></td>
                </tr>
            </table>

            <button type="submit" class="save-btn">Save Changes</button>
        </form>
    </div>

  <div id="doctors" class="page">
    <h3>Doctors</h3>

    <!-- Add Doctor Button -->
    <a href="doctor_signup.php" class="add-doctor-btn">+ Add Doctor</a>

    <?php
    // Fetch hospital_id using hospital email
    $hospital_id_query = "SELECT id FROM hospitals WHERE email = ?";
    $stmt = $link->prepare($hospital_id_query);
    $stmt->bind_param("s", $hospital_email);
    $stmt->execute();
    $hospital_id_result = $stmt->get_result();

    if ($hospital_id_result->num_rows > 0) {
        $hospital_data = $hospital_id_result->fetch_assoc();
        $hospital_id = $hospital_data['id'];

        // Fetch doctors associated with this hospital
        $doctors_query = "SELECT first_name, last_name, dob, mobile, sex FROM doctors WHERE hospital_id = ?";
        $stmt = $link->prepare($doctors_query);
        $stmt->bind_param("i", $hospital_id);
        $stmt->execute();
        $doctors_result = $stmt->get_result();

        if ($doctors_result->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>DOB</th>
                        <th>Mobile</th>
                        <th>Sex</th>
                    </tr>";

            while ($doctor = $doctors_result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($doctor['first_name']) . "</td>
                        <td>" . htmlspecialchars($doctor['last_name']) . "</td>
                        <td>" . htmlspecialchars($doctor['dob']) . "</td>
                        <td>" . htmlspecialchars($doctor['mobile']) . "</td>
                        <td>" . htmlspecialchars($doctor['sex']) . "</td>
                    </tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No doctors found for this hospital.</p>";
        }
    } else {
        echo "<p>Hospital not found.</p>";
    }
    ?>
</div>




    <div id="staff" class="page">
    <h3>Hospital Staff</h3>

    <!-- Add Staff Button -->
    <a href="add_staff.php" class="add-staff-btn">+ Add Staff</a>

    <?php
    // Fetch hospital_id using hospital email
    $hospital_id_query = "SELECT id FROM hospitals WHERE email = ?";
    $stmt = $link->prepare($hospital_id_query);
    $stmt->bind_param("s", $hospital_email);
    $stmt->execute();
    $hospital_id_result = $stmt->get_result();

    if ($hospital_id_result->num_rows > 0) {
        $hospital_data = $hospital_id_result->fetch_assoc();
        $hospital_id = $hospital_data['id'];

        // Fetch staff members associated with this hospital
        $staff_query = "SELECT first_name, last_name, role, email, password, phone FROM hospital_staff WHERE hospital_id = ?";
        $stmt = $link->prepare($staff_query);
        $stmt->bind_param("i", $hospital_id);
        $stmt->execute();
        $staff_result = $stmt->get_result();

        if ($staff_result->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Phone</th>
                    </tr>";

            while ($staff = $staff_result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($staff['first_name']) . "</td>
                        <td>" . htmlspecialchars($staff['last_name']) . "</td>
                        <td>" . htmlspecialchars($staff['role']) . "</td>
                        <td>" . htmlspecialchars($staff['email']) . "</td>
                        <td>" . htmlspecialchars($staff['password']) . "</td>
                        <td>" . htmlspecialchars($staff['phone']) . "</td>
                    </tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No staff members found for this hospital.</p>";
        }
    } else {
        echo "<p>Hospital not found.</p>";
    }
    ?>
</div>

</div>

    <script>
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
</script>
<script>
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
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
