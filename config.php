<?php
// Database configuration
$host = 'localhost';  // Database host (usually localhost)
$dbname = 'disha';  // Name of your database
$username = 'root';  // Database username
$password = '';  // Database password

// Create a connection to the MySQL database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
