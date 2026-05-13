<?php
$servername = "localhost";  // Nama host, biasanya localhost
$username = "root";  // Username MySQL
$password = "";  // Password MySQL
$dbname = "approval";  // Nama database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
