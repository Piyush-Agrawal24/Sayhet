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
            
        }
        .container {
            width: 210mm; /* A4 width */
            max-width: 100%; /* Prevent overflow */
            margin: 20px auto;
            background: white;
            
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .pdf-content {
            
            background: white;
            margin-inline: 30px;
             page-break-inside: avoid; /* Prevent elements from splitting */
             break-inside: avoid-page; /* Ensure entire content stays together */
            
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
            
            padding: 20px;
            background: #fff;
            
        }
        .heading {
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
            
        }
        table, th, td {
            
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f4f4f4;
        }
        @media print {
    body, html {
        margin: 0;
        padding: 0;
        width: 100%;
        height: 100%;
        
        
    }
    input[type="text"], textarea {
    border: none; /* Removes the border */
    outline: none; /* Removes the focus outline */
    background: transparent; /* Makes the background transparent */
    width: 100%; /* Ensures it fits the table cell */
}
    

}


    .vital-inputs {
        display: grid;
        grid-template-columns: repeat(2, 1fr); /* Two columns */
        gap: 10px; /* Space between elements */
        align-items: center;
    }

    .vital-inputs label {
        display: flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .vital-inputs input {
        width: 100px; /* Adjust width */
        text-align: center;
        border: 1px solid #ccc;
        padding: 3px;
        border-radius: 5px;
    }
    
 tbody tr td button {
    visibility: hidden; /* Hide button by default */
}

 tbody tr:hover td button {
    visibility: visible; /* Show button when hovering over the row */
}


    </style>
</head>
<body>
  
      
    <div class="container">
        <div >
        <!-- Doctor & Hospital Details -->
        <div class="pdf-content" >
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
         </div>
         
         
        <div class="pdf-content" > 
        <!-- Patient Details -->
        <header>
            <div class="patient-info">
                <h2><?php echo $patient['first_name'] . ' ' . $patient['last_name']; ?></h2>
                <p>ID: <?php echo $patient['id']; ?> | DoB: <?php echo $patient['dob']; ?> | <?php echo $patient['sex']; ?> | <?php echo $patient['mobile']; ?> | <?php echo $patient['city']; ?></p>
            </div>
           

        </header>
         </div>
     
        <section class="pdf-content">
            <h3>Vitals</h3>
           <div class="vital-inputs">
                <label>Height: <input type="text"> cm</label>
                <label>Weight: <input type="text"> kg</label>
                <label>Pulse: <input type="text"> bpm</label>
                <label>Temperature: <input type="text"> F</label>
                <label>BP: <input type="text"> / <input type="text"> mmHg</label>
            </div>
        </section>
         
        
        <br>
        <section class="pdf-content">
            
            <table id="complaints-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Complaints</th>
                       
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><input type="text"></td>
                       
                        <td style="text-align:right;"><button onclick="removeRow(this)">❌</button></td>
                    </tr>
                </tbody>
            </table>
        </section>
        
         <br>
        <section class="pdf-content">
            
            <table id="diagnosis-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th colspan="2">Diagnosis</th>
                        
                       
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><input type="text"></td>
                        
                        <td style="text-align:right;" ><button onclick="removeRow(this)">❌</button></td>
                    </tr>
                </tbody>
            </table>
        </section>
        
        <section class="pdf-content">
           
            <table id="prescription-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th colspan="2">Medicine</th>
                       
                       
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td> Medicine: <input type="text"> <br> Dosage:&nbsp;&nbsp;&nbsp;<input type="text"></td>
                        
                        <td> Frequency: <input type="text"> <br> Duration:&nbsp;&nbsp;&nbsp;&nbsp; <input type="text"> </td>
                       
                        
                       
                        <td style="text-align:right;" ><button onclick="removeRow(this)">❌</button></td>
                    </tr>
                </tbody>
            </table>
        </section>
         </div>
         
         
        <section class="pdf-content">
            <h3>Tests REQ</h3>
            <input type="text">
            <br>
            
            <footer style="text-align: center; margin-top: 20px; font-size: 14px; color: #555;">
    Powered by <strong>Sayhet</strong> - <a href="https://www.sayhet.com" target="_blank">www.sayhet.com</a>
</footer>


        </section>
        
      <div class="wrapper">
    <!-- Download PDF button -->
    <button id="download-btn" class="btn btn-primary">Download PDF</button> 

    <!-- Go Back button -->
    <button onclick="goBack()" class="btn btn-secondary">Go Back</button>
</div>

<script>
    function goBack() {
        window.history.back(); // Redirects to the previous page
    }
</script>



         </div>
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
    // Get the customer's name safely from PHP
    const customerName = <?php echo json_encode($patient['first_name'] . ' ' . $patient['last_name']); ?>;
    const userId = <?php echo json_encode($patient['id']); ?>; // Get user ID from PHP

    document.getElementById('download-btn').addEventListener('click', function () {
        var elements = document.querySelectorAll('.pdf-content'); 
        var combinedContent = document.createElement('div'); 

        elements.forEach(element => {
            let clonedElement = element.cloneNode(true);
            clonedElement.style.pageBreakInside = 'avoid';
            combinedContent.appendChild(clonedElement);
        });

        // Hide specific elements during PDF generation
        var hiddenElements = document.querySelectorAll('.hide-in-pdf');
        hiddenElements.forEach(el => el.style.display = 'none');

        // Store original styles
        var inputElements = document.querySelectorAll('input[type="text"], textarea');
        var originalStyles = [];
        inputElements.forEach((el, index) => {
            originalStyles[index] = el.style.cssText;
            el.style.border = 'none';
            el.style.outline = 'none';
            el.style.background = 'transparent';
            el.style.width = '100%';
        });

        var opt = {
            filename: `${customerName}_prescription.pdf`,
            margin: 0,
            image: { type: 'jpeg', quality: 1.0 },
            html2canvas: { scale: 3, useCORS: true, scrollY: 0 },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(combinedContent).toPdf().get('pdf').then(function (pdf) {
            var pdfBlob = pdf.output('blob');

            var formData = new FormData();
            formData.append('pdf', pdfBlob, `${customerName}_prescription.pdf`);
            formData.append('user_id', userId);
            formData.append('document_type', 'Prescriptions');

            fetch('upload_pdf.php', {
                method: 'POST',
                body: formData
            }).then(response => response.text()).then(data => {
                console.log(data); // Debugging response from server
                
            }).catch(error => console.error('Error:', error));

        }).save().then(() => {
            // Restore hidden elements
            hiddenElements.forEach(el => el.style.display = '');
            inputElements.forEach((el, index) => {
                el.style.cssText = originalStyles[index];
            });
        });
    });
</script>




</body>
</html>
