<?php
// Delete Medicine Page

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Include database connection
require_once('../config/db.php');

$user_id = $_SESSION['user_id'];

// Check if medicine ID is provided
if (isset($_GET['id'])) {
    $medicine_id = $_GET['id'];
    
    // Verify that this medicine belongs to the current user (security check)
    $check_sql = "SELECT user_id FROM medicines WHERE id = $medicine_id";
    $check_result = mysqli_query($conn, $check_sql);
    $medicine = mysqli_fetch_assoc($check_result);
    
    if ($medicine && $medicine['user_id'] == $user_id) {
        // Delete the medicine
        $sql = "DELETE FROM medicines WHERE id = $medicine_id";
        
        if (mysqli_query($conn, $sql)) {
            // Redirect back to dashboard
            header("Location: index.php?message=deleted");
            exit();
        }
    }
}

// If something goes wrong, redirect back
header("Location: index.php");
exit();
?>
