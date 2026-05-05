<?php


// Database credentials
$db_host = 'localhost';      
$db_user = 'root';           
$db_pass = '';               
$db_name = 'medicine_tracker'; 

// Create connection using mysqli
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

?>
