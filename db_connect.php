<?php
// Set error reporting for development
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

// Database credentials (replace with your actual details)
$hostname = "localhost";
$username = "root";
$password = "";
$database = "travel_agency";

// Create database connection
$conn = mysqli_connect($hostname, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set character set to utf8
mysqli_set_charset($conn, "utf8");
?>