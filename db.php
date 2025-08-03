<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitgear_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?><?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitgear_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

