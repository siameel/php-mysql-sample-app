<?php
$servername = "database-1.ct2k4iaq0hov.eu-north-1.rds.amazonaws.com"; // your RDS endpoint
$username = "admin";
$password = "YourRDSPassword";
$dbname = "yourdatabase";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully to RDS!";
?>
