<?php
session_start();
include 'config.php'; // Include database connection

// Ensure the doctor is logged in
if (!isset($_SESSION['email'])) {
    // Check if the remember_me_token cookie exists
    if (isset($_COOKIE['hospital_remember_me_token'])) {
        $token = $_COOKIE['hospital_remember_me_token'];

        // Verify the token in the database
        $sql = "SELECT email FROM hospitals WHERE remember_token = ?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $hospital = $result->fetch_assoc();
            $_SESSION['email'] = $hospital['email']; // Log in the doctor
        } else {
            header("Location: hospital_login.php");
            exit();
        }
    } else {
        header("Location: hospital_login.php");
        exit();
    }
}

// Get the hospital's email from the session
$hospital_email = $_SESSION['email'];

// Fetch hospital details from the database
$sql = "SELECT hospital_name, location, phone, doctors, timings, facilities, pharmacy_available, staff_count, email 
        FROM hospitals WHERE email = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $hospital_email);
$stmt->execute();
$result = $stmt->get_result();

$hospital_stmt = $link->prepare("SELECT id, hospital_name FROM hospitals WHERE email = ?");
$hospital_stmt->bind_param("s", $hospital_email);
$hospital_stmt->execute();
$hospital = $hospital_stmt->get_result()->fetch_assoc();
$hospital_id = $hospital['id'];

// Fetch available roles dynamically from database
$role_stmt = $link->prepare("SHOW COLUMNS FROM hospital_staff LIKE 'role'");
$role_stmt->execute();
$role_result = $role_stmt->get_result()->fetch_assoc();
preg_match("/^enum\((.*)\)$/", $role_result['Type'], $matches);
$roles = str_getcsv($matches[1], ",", "'");

// Fetch staff details
$staff_stmt = $link->prepare("SELECT * FROM hospital_staff WHERE hospital_id = ?");
$staff_stmt->bind_param("i", $hospital_id);
$staff_stmt->execute();
$staff_result = $staff_stmt->get_result();

if ($result->num_rows > 0) {
    $hospital = $result->fetch_assoc();
} else {
    echo "Hospital not found!";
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
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Helvetica, Arial, sans-serif;
    }

    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        background-color: #eaf7ff;
    }

    .container {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 20px;
    }

    .header {
        width: 100%;
        padding: 10px 20px;
        background-color: #f8f9fa;
        border-radius:20px;
    }
    
    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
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
    
    .dashboard-container {
        display: flex;
        width: 100%;
        gap: 20px; /* Space between content sections */
    }

    /* Sidebar Styling */
    .sidebar {
        width: 260px;
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 20px;
        height: 100vh;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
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
        font-size: 16px;
    }

    .sidebar ul li a {
        text-decoration: none;
        color: #333;
        font-size: 15px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px;
        border-radius: 6px;
        transition: 0.3s;
    }

    .sidebar ul li:hover,
    .sidebar ul li.active {
        background-color: #71c6d1;
        color: white;
        font-weight: bold;
    }

    /* Main Dashboard Content */
    .dashboard-content {
        flex: 1;
        padding: 20px;
        background: white;
        border-radius: 20px;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    }

    /* Staff Content */
    .staff-content {
        flex: 1;
        padding: 20px;
        background: white;
        border-radius: 20px;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    /* Table Styling */
    .staff-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .staff-table th, .staff-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    .staff-table th {
        background: #71c6d1;
        color: white;
    }

    .staff-table tr:hover {
        background-color: #f1f1f1;
    }

    /* Add Staff Button */
    .add-staff-btn {
        background: #28a745;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-bottom: 10px;
    }

    .add-staff-btn:hover {
        background: #218838;
    }

    /* Modal Styling */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: white;
        padding: 20px;
        border-radius: 10px;
        width: 400px;
        text-align: center;
    }

    .modal input, .modal select {
        width: 100%;
        padding: 8px;
        margin: 5px 0;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .modal button {
        background: #007bff;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
    }

    .modal button:hover {
        background: #0056b3;
    }

    .close-btn {
        background: red;
        color: white;
        padding: 5px 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 10px;
    }

    /* Responsive Design */
    @media screen and (max-width: 1024px) {
        .dashboard-container {
            flex-direction: column;
        }

        .staff-content {
            margin-top: 20px;
        }
    }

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
                    <span class="user-name"><?php echo $greeting . ', ' . htmlspecialchars($hospital['hospital_name']) . '!'; ?></span>
            
                    <div class="profile-dropdown">
                        <img src="media/hospital.png" alt="Profile" class="profile-icon" onclick="toggleDropdown()">
                        <div class="dropdown-menu" id="dropdownMenu">
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="dashboard_container">
            <div class="main">
                  <aside class="sidebar">
                    <nav>
                      <div class="menu-section">
                        <ul>
                          <li><a href="#">Dashboard</a></li>
                          <li><a href="hospital_add_doctors.php">Doctors</a></li>
                          <li><a href="hospital_create_staff.php">Staff</a></li>
                          <li><a href="#">Patients</a></li>
                          <li><a href="#">Financials</a></li>
                          <li><a href="#">Pricings</a></li>
                          <li><a href="#">Payrolls</a></li>
                          <li><a href="#">Widgets</a></li>
                          <li><a href="#">Timings</a></li>
                          <li><a href="#">Issues</a></li>
                          <li><a href="#">Settings</a></li>
                        </ul>
                      </div>
                    </nav>
                  </aside>
            </div>
        </div>
        
        <div class="statff-container mt-5">
            <h2><?php echo $hospital['hospital_name']; ?> - Staff Management</h2>
            
            <button class="btn btn-primary my-3" onclick="document.getElementById('addStaffModal').style.display='block'">Add Staff</button>
    
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Password</th> <!-- New Column for Receptionist Password -->                
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($staff = $staff_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $staff['id']; ?></td>
                            <td><?php echo $staff['first_name'] . ' ' . $staff['last_name']; ?></td>
                            <td><?php echo $staff['role']; ?></td>
                            <td><?php echo $staff['email']; ?></td>
                            <td><?php echo $staff['phone']; ?></td>
                            <!-- Password Column (Only for Receptionist) -->
                            <td>
                                <?php if ($staff['role'] === "Receptionist"): ?>
                                    <span class="password-text" id="password_<?php echo $staff['id']; ?>">****</span>
                                    <i class="fa fa-eye" onclick="togglePassword('<?php echo $staff['id']; ?>')"></i>
                                <?php else: ?>
                                    
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editStaff(
                                    <?php echo $staff['id']; ?>, 
                                    '<?php echo $staff['first_name']; ?>', 
                                    '<?php echo $staff['last_name']; ?>', 
                                    '<?php echo $staff['role']; ?>', 
                                    '<?php echo $staff['email']; ?>', 
                                    '<?php echo $staff['phone']; ?>',
                                    '<?php echo ($staff['role'] === "Receptionist") ? "yes" : "no"; ?>'
                                )">Edit</button>


                                <button class="btn btn-danger btn-sm" onclick="deleteStaff(<?php echo $staff['id']; ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    
        <!-- Add Staff Modal -->
        <div id="addStaffModal" class="modal">
            <div class="modal-content">
                <h2>Add New Staff Member</h2>
                <form action="add_staff" method="POST">
                    <input type="hidden" name="hospital_id" value="<?php echo $hospital_id; ?>">
        
                    <label>First Name:</label>
                    <input type="text" name="first_name" required>
        
                    <label>Last Name:</label>
                    <input type="text" name="last_name" required>
        
                    <label>Role:</label>
                    <select name="role" id="add_role" required onchange="toggleNewRoleField()">
                        <?php foreach ($roles as $role): ?>
                            <option value="<?php echo $role; ?>"><?php echo $role; ?></option>
                        <?php endforeach; ?>
                        <option value="Other">Other</option>
                    </select>
                    
                    <!-- Field for entering new role -->
                    <div id="newRoleContainer" style="display: none;">
                        <label>Specify New Role:</label>
                        <input type="text" name="new_role" id="new_role">
                    </div>
        
                    <label>Email:</label>
                    <input type="email" name="email" required>
        
                    <label>Phone:</label>
                    <input type="text" name="phone" required>
        
                    <!-- Password Field (Hidden Initially) -->
                    <div id="addPasswordContainer" style="display: none;">
                        <label>Password (Only for Receptionist):</label>
                        <input type="password" name="password">
                    </div>
        
                    <button type="submit">Add Staff</button>
                    <button type="button" class="close-btn" onclick="closeAddModal()">Cancel</button>
                </form>
            </div>
        </div>

        
        <!-- Edit Staff Modal -->
        <div id="editStaffModal" class="modal">
            <div class="modal-content">
                <h2>Edit Staff Member</h2>
                <form action="edit_staff" method="POST">
                    <input type="hidden" name="staff_id" id="edit_staff_id">
        
                    <label>First Name:</label>
                    <input type="text" name="first_name" id="edit_first_name" required>
        
                    <label>Last Name:</label>
                    <input type="text" name="last_name" id="edit_last_name" required>
        
                    <label>Role:</label>
                    <select name="role" id="edit_role" required onchange="toggleEditRoleField()">
                        <?php foreach ($roles as $role) { ?>
                            <option value="<?php echo $role; ?>"><?php echo $role; ?></option>
                        <?php } ?>
                        <option value="Other">Other</option>
                    </select>
        
                    <!-- New Role Input (Hidden initially) -->
                    <div id="editNewRoleContainer" style="display: none;">
                        <label>Specify New Role:</label>
                        <input type="text" name="new_role" id="edit_new_role">
                    </div>
        
                    <label>Email:</label>
                    <input type="email" name="email" id="edit_email" required>
        
                    <label>Phone:</label>
                    <input type="text" name="phone" id="edit_phone" required>
        
                    <!-- Password Field for Receptionist -->
                    <div id="editPasswordContainer" style="display: none;">
                        <label>Password (Only for Receptionist):</label>
                        <div style="display: flex; align-items: center;">
                            <input type="password" name="password" id="edit_password" value="****" readonly>
                            <i class="fa fa-eye" id="toggleEditPassword" style="cursor: pointer; margin-left: 10px;"></i>
                        </div>
                    </div>
        
                    <button type="submit">Save Changes</button>
                    <button type="button" class="close-btn" onclick="closeEditModal()">Cancel</button>
                </form>
            </div>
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
        
        function toggleNewRoleField() {
            let roleDropdown = document.getElementById("add_role");
            let newRoleContainer = document.getElementById("newRoleContainer");
            if (roleDropdown.value === "Other") {
                newRoleContainer.style.display = "block";
            } else {
                newRoleContainer.style.display = "none";
            }
        }

        function toggleAddPasswordField() {
            let role = document.getElementById('add_role').value;
            if (role === "Receptionist") {
                document.getElementById('addPasswordContainer').style.display = "block";
            } else {
                document.getElementById('addPasswordContainer').style.display = "none";
            }
        }
        
        function togglePassword(staffId) {
            let passwordSpan = document.getElementById('password_' + staffId);
        
            if (passwordSpan.innerText === "****") {
                // Fetch password from the database using AJAX
                fetch(`fetch_password?staff_id=${staffId}`)
                    .then(response => response.text())
                    .then(data => {
                        passwordSpan.innerText = data; // Show password
                    })
                    .catch(error => console.error("Error fetching password:", error));
            } else {
                passwordSpan.innerText = "****"; // Mask password again
            }
        }

        
        function closeAddModal() {
            document.getElementById('addStaffModal').style.display = "none";
        }

        
        function editStaff(id, firstName, lastName, role, email, phone, isReceptionist) {
            document.getElementById('edit_staff_id').value = id;
            document.getElementById('edit_first_name').value = firstName;
            document.getElementById('edit_last_name').value = lastName;
            document.getElementById('edit_role').value = role;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_phone').value = phone;
        
            // Show/hide password field based on role
            if (role === "Receptionist") {
                document.getElementById('editPasswordContainer').style.display = "block";
            } else {
                document.getElementById('editPasswordContainer').style.display = "none";
            }
        
            // Show "Specify New Role" field if "Other" is selected
            if (role === "Other") {
                document.getElementById('editNewRoleContainer').style.display = "block";
            } else {
                document.getElementById('editNewRoleContainer').style.display = "none";
            }
        
            document.getElementById('editStaffModal').style.display = "flex";
        }

        document.getElementById("toggleEditPassword").addEventListener("click", function() {
            let passwordInput = document.getElementById("edit_password");
        
            if (passwordInput.type === "password") {
                // Fetch actual password from database via AJAX
                let staffId = document.getElementById("edit_staff_id").value;
                
                fetch(`fetch_password.php?staff_id=${staffId}`)
                    .then(response => response.text())
                    .then(data => {
                        passwordInput.value = data; // Show actual password
                        passwordInput.type = "text";
                        passwordInput.removeAttribute("readonly"); // Make it editable
                    })
                    .catch(error => console.error("Error fetching password:", error));
            } else {
                passwordInput.type = "password";
                passwordInput.value = "****"; // Hide password again
                passwordInput.setAttribute("readonly", "true"); // Make it read-only again
            }
        });
        
        function toggleEditRoleField() {
            let role = document.getElementById('edit_role').value;
        
            if (role === "Other") {
                document.getElementById('editNewRoleContainer').style.display = "block";
            } else {
                document.getElementById('editNewRoleContainer').style.display = "none";
            }
        
            if (role === "Receptionist") {
                document.getElementById('editPasswordContainer').style.display = "block";
            } else {
                document.getElementById('editPasswordContainer').style.display = "none";
            }
        }
        
        function closeEditModal() {
            document.getElementById('editStaffModal').style.display = "none";
        }


        function deleteStaff(id) {
            if (confirm("Are you sure you want to delete this staff member?")) {
                window.location.href = "delete_staff.php?id=" + id;
            }
        }
    </script>
</body>
</head>