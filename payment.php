<?php
include 'db.php';

$fullname = $_POST["fullname"];
$email = $_POST["email"];
$amount = $_POST["amount"];
$method = $_POST["method"];
$transaction_id = $_POST["transaction_id"];

$sql = "INSERT INTO payments (fullname, email, amount, method, transaction_id)
        VALUES ('$fullname', '$email', '$amount', '$method', '$transaction_id')";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Status</title>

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
            margin-bottom: 10px;
        }

        p {
            font-size: 18px;
        }

        .error {
            color: #d9534f;
            font-weight: bold;
            font-size: 18px;
        }
    </style>
</head>

<body>

<div class="box">

<?php
if (mysqli_query($conn, $sql)) {
    echo "<h2>Payment Successful!</h2>";
    echo "<p>Thank you for booking with us.</p>";
} else {
    echo "<p class='error'>Payment Error: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);
?>

</div>

</body>
</html>

