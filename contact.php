<?php
include 'db.php';   // database connection file

// Collect form data
$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

// Insert into database
$sql = "INSERT INTO contact_messages (name, email, subject, message)
        VALUES ('$name', '$email', '$subject', '$message')";

?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Status</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef2f3;
        text-align: center;
        padding-top: 70px;
    }

    .box {
        width: 450px;
        margin: auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 12px rgba(0,0,0,0.2);
    }

    h2 {
        color: #28a745;
    }

    p {
        font-size: 18px;
    }

    .error {
        color: #d9534f;
        font-size: 18px;
        font-weight: bold;
    }
</style>
</head>
<body>

<div class="box">

<?php
if (mysqli_query($conn, $sql)) {
    echo "<h2>Message Sent Successfully!</h2>";
    echo "<p>Thank you for contacting Dream Travels. We will get back to you soon.</p>";
} else {
    echo "<p class='error'>Error: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);
?>

</div>

</body>
</html>
