<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = htmlspecialchars($_POST["first_name"]);
    $last_name = htmlspecialchars($_POST["last_name"]);
    $mobile = htmlspecialchars($_POST["mobile"]);
    $city = htmlspecialchars($_POST["city"]);
    $email = htmlspecialchars($_POST["email"]);
    $enquiry = htmlspecialchars($_POST["enquiry"]);

    $to = "vineetchopade895@gmail.com"; // Replace with your email
    $subject = "New Enquiry from $first_name $last_name";
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $message = "
    <html>
    <head>
        <title>New Enquiry</title>
    </head>
    <body>
        <h2>New Enquiry Details</h2>
        <p><strong>Name:</strong> $first_name $last_name</p>
        <p><strong>Mobile No:</strong> $mobile</p>
        <p><strong>City:</strong> $city</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Enquiry:</strong><br> $enquiry</p>
    </body>
    </html>";

    if (mail($to, $subject, $message, $headers)) {
        echo "<script>alert('Enquiry Sent Successfully!');window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Failed to Send Enquiry. Please Try Again!');window.location.href='index.html';</script>";
    }
}
?>
