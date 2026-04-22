<?php
session_start();
include 'config.php'; // Ensure this file connects to the database

if (!isset($_SESSION['doctor_id']) || !isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

$doctor_id = $_SESSION['doctor_id'];
$user_id = $_SESSION['user_id'];

// Check if the patient has an appointment with the logged-in doctor
$appointment_check = $link->prepare("SELECT * FROM appointments WHERE user_id = ? AND doctor_id = ?");
$appointment_check->bind_param("ii", $user_id, $doctor_id);
$appointment_check->execute();
$result = $appointment_check->get_result();

if ($result->num_rows === 0) {
    die("Unauthorized: No appointment found.");
}

// Fetch patient details securely
$patient_stmt = $link->prepare("SELECT * FROM users WHERE id = ?");
$patient_stmt->bind_param("i", $user_id);
$patient_stmt->execute();
$patient_result = $patient_stmt->get_result();
$patient = $patient_result->fetch_assoc();

// Fetch doctor details securely
$doctor_stmt = $link->prepare("SELECT * FROM doctors WHERE id = ?");
$doctor_stmt->bind_param("i", $doctor_id);
$doctor_stmt->execute();
$doctor_result = $doctor_stmt->get_result();
$doctor = $doctor_result->fetch_assoc();

// Fetch hospital details securely (based on hospital_id from doctor table)
$hospital_stmt = $link->prepare("SELECT * FROM hospitals WHERE id = ?");
$hospital_stmt->bind_param("i", $doctor['hospital_id']);
$hospital_stmt->execute();
$hospital_result = $hospital_stmt->get_result();
$hospital = $hospital_result->fetch_assoc();

// If patient not found
if (!$patient) {
    die("Patient not found.");
}

// Handle prescription submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $pulse = $_POST['pulse'];
    $bp = $_POST['bp'];
    $temperature = $_POST['temperature'];
    $complaints = json_encode($_POST['complaints'] ?? []);
    $diagnosis = json_encode($_POST['diagnosis'] ?? []);
    $medicines = json_encode($_POST['medicines'] ?? []);
    $advice = $_POST['advice'];
    $tests = json_encode($_POST['tests'] ?? []);

    // Insert prescription into user_records
    $stmt = $link->prepare("INSERT INTO user_records (user_id, document_type, file_path, uploaded_at, doctor_name, hospital_name) VALUES (?, 'Prescriptions', '', NOW(), ?, '')");
    $stmt->bind_param("is", $user_id, $_SESSION['doctor_name']);

    if ($stmt->execute()) {
        echo "<script>alert('Prescription saved successfully!'); window.location.href='doctor_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error saving prescription.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>

    <title>Prescription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }
        .patient-info h2 {
            margin: 0;
            font-size: 22px;
        }
        .patient-info p {
            margin: 5px 0 0;
            color: #555;
        }
        .end-consultation {
            background: red;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        section {
            margin-top: 20px;
            padding: 10px;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
        }
        h3 {
            border-bottom: 2px solid #ddd;
            padding-bottom: 5px;
        }
        .vital-inputs label {
            display: inline-block;
            margin-right: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f4f4f4;
        }
    </style>
</head>
<body>
  <div id="content">
    <div class="container">
        <!-- Doctor & Hospital Details -->
        <header>
            <div class="hospital-info">
                <h2><?php echo $hospital['hospital_name']; ?></h2>
                <p><?php echo $hospital['location'] . ', ' . $hospital['city']; ?></p>
                <p>Phone: <?php echo $hospital['phone']; ?></p>
            </div>
            <div class="doctor-info">
                <h2>Dr. <?php echo $doctor['first_name'] . ' ' . $doctor['last_name']; ?></h2>
                <p><?php echo $doctor['degree']; ?> | <?php echo $doctor['speciality']; ?> | Experience: <?php echo $doctor['experience']; ?> years</p>
                <p>Phone: <?php echo $doctor['mobile']; ?> | Email: <?php echo $doctor['email']; ?></p>
            </div>
        </header>

        <!-- Patient Details -->
        <header>
            <div class="patient-info">
                <h2><?php echo $patient['first_name'] . ' ' . $patient['last_name']; ?></h2>
                <p>ID: <?php echo $patient['id']; ?> | DoB: <?php echo $patient['dob']; ?> | <?php echo $patient['sex']; ?> | <?php echo $patient['mobile']; ?> | <?php echo $patient['city']; ?></p>
            </div>
            <a href="view_prescription.php?user_id=<?php echo $user_id; ?>&doctor_id=<?php echo $doctor_id; ?>" target="_blank">
                <button class="end-consultation">Save</button>
            </a>

        </header>
        <section class="vitals">
            <h3>Vitals</h3>
            <div class="vital-inputs">
                <label>Height: <input type="text" value=""> cm</label>
                <label>Weight: <input type="text" value=""> kg</label>
                <label>Pulse: <input type="text"> bpm</label>
                <label>BP: <input type="text" value=""> / <input type="text" value=""> mmHg</label>
                <label>Temperature: <input type="text"> F</label>
            </div>
        </section>
        <section class="complaints">
            <h3>Complaints</h3>
            <table id="complaints-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Complaints</th>
                        <th>Frequency</th>
                        <th>Severity</th>
                        <th>Duration</th>
                        <th>Date</th>
                        <th>❌</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="date"></td>
                        <td><button onclick="removeRow(this)">❌</button></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section class="diagnosis">
            <h3>Diagnosis</h3>
            <table id="diagnosis-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Diagnosis</th>
                        <th>Duration</th>
                        <th>Date</th>
                        <th>❌</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="date"></td>
                        <td><button onclick="removeRow(this)">❌</button></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section class="prescription">
            <h3>Rx</h3>
            <table id="prescription-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Medicine</th>
                        <th>Dose</th>
                        <th>When</th>
                        <th>Frequency</th>
                        <th>Duration</th>
                        <th>Notes / Instructions</th>
                        <th>❌</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><button onclick="removeRow(this)">❌</button></td>
                    </tr>
                </tbody>
            </table>
        </section>
        <section class="advice">
            <h3>Tests</h3>
            <input type="text">
        </section>
        <section class="tests">
            <h3>Tests Requested</h3>
            <input type="text">
        </section>
    </div>


<div class="wrapper">
<!-- Download PDF button -->
<button id="download-btn" class="btn btn-primary">Download PDF</button>
</div>

    <script>
        function validateForm() {
            let height = document.forms["prescriptionForm"]["height"].value;
            let weight = document.forms["prescriptionForm"]["weight"].value;
            let pulse = document.forms["prescriptionForm"]["pulse"].value;
            let bp = document.forms["prescriptionForm"]["bp"].value;
            let temperature = document.forms["prescriptionForm"]["temperature"].value;
            let complaints = document.forms["prescriptionForm"]["complaints"].value;
            let diagnosis = document.forms["prescriptionForm"]["diagnosis"].value;
            let medicines = document.forms["prescriptionForm"]["medicines"].value;

            if (height == "" || weight == "" || pulse == "" || bp == "" || temperature == "" || complaints == "" || diagnosis == "" || medicines == "") {
                alert("All fields must be filled out!");
                return false;
            }
        }


        function addRow(tableId) {
            let table = document.getElementById(tableId).getElementsByTagName('tbody')[0];
            let rows = table.getElementsByTagName('tr');
            let lastRow = rows[rows.length - 1];
            let inputs = lastRow.getElementsByTagName('input');

            // Check if the last row has any input
            let isFilled = Array.from(inputs).some(input => input.value.trim() !== "");

            if (isFilled) {
                let newRow = lastRow.cloneNode(true);
                let rowCount = rows.length + 1;
                newRow.cells[0].innerText = rowCount; // Update row number

                // Clear input values
                let newInputs = newRow.getElementsByTagName('input');
                Array.from(newInputs).forEach(input => input.value = "");

                // Append new row
                table.appendChild(newRow);
            }
        }

        // Attach event listeners to all input fields for auto-adding rows
        document.querySelectorAll("table tbody tr input").forEach(input => {
            input.addEventListener("input", function() {
                let tableId = this.closest("table").id;
                addRow(tableId);
            });
        });

        // Remove row function (prevents deleting the first row)
        function removeRow(button) {
            let table = button.closest("tbody");
            let rows = table.getElementsByTagName("tr");

            if (rows.length > 1) {
                button.closest("tr").remove();
                updateRowNumbers(table);
            }
        }

        // Update row numbers after deleting a row
        function updateRowNumbers(table) {
            let rows = table.getElementsByTagName("tr");
            Array.from(rows).forEach((row, index) => {
                row.cells[0].innerText = index + 1;
            });
        }
    </script>
    
   <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    // Get the customer's name safely from PHP and format it
    const customerName = <?php echo json_encode($patient['first_name'] . ' ' . $patient['last_name']); ?>;

    document.getElementById('download-btn').addEventListener('click', function () {
        var element = document.getElementById('content'); // The element to be converted to PDF

        var opt = {
            filename: `${customerName}_prescription.pdf`, // Name formatting
            margin: 0, // **No margins - starts from the very top**
            image: { type: 'jpeg', quality: 1.0 },
            html2canvas: { scale: 3, useCORS: true },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        // Generate and download the PDF without any extra spacing
        html2pdf().set(opt).from(element).save();
    });
</script>


</body>
</html>
