<?php
// config.php
$host = "localhost";
$user = "root"; // default for XAMPP
$password = ""; // default is empty
$database = "user_auth";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
