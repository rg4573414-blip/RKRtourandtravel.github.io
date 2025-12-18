<?php
include 'db.php';

$destination = $_POST["destination"];
$date = $_POST["date"];
$people = $_POST["people"];
$fullname = $_POST["fullname"];
$email = $_POST["email"];
$phone = $_POST["phone"];

$sql = "INSERT INTO bookings (destination, date, people, fullname, email, phone)
        VALUES ('$destination', '$date', '$people', '$fullname', '$email', '$phone')";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Status</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f3;
            text-align: center;
            padding-top: 60px;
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

        a {
            color: #007bff;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .error {
            color: #d9534f;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="box">

<?php
if (mysqli_query($conn, $sql)) {
    echo "<h2>Booking Successful!</h2>";
    echo "<p> Proceed to Payment → <a href='payment.html'>Click Here</a></p>";
} else {
    echo "<p class='error'>Error: " . mysqli_error($conn) . "</p>";
}
mysqli_close($conn);
?>

</div>

</body>
</html>

