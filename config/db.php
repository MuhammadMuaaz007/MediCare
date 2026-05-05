<?php
// Database Configuration File
// This file connects to MySQL using mysqli

// Database credentials
$db_host = 'localhost';      // XAMPP default host
$db_user = 'root';           // XAMPP default user
$db_pass = '';               // XAMPP default password (empty)
$db_name = 'medicine_tracker'; // Database name

// Create connection using mysqli
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set character set to UTF-8
mysqli_set_charset($conn, "utf8");

// Return connection object for use in other files
?>
