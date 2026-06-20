<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "uniconnect";

// Create database connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check database connection
if ($conn->connect_error) {
    die("❌ Database Connection Failed: " . $conn->connect_error);
}
?>