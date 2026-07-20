<?php
/**
 * Database Configuration Template
 * 
 * Rename this file to connection.php and fill in your credentials.
 * Do NOT commit connection.php to version control!
 */

$host = 'localhost';
$user = 'root';
$password = '';           // Your MySQL password
$database = 'carproject'; // Your database name

// Create connection
$conn = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");
?>