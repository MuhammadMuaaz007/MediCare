<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once('../config/db.php');

$user_id = $_SESSION['user_id'];
if (isset($_GET['id'])) {
    $medicine_id = $_GET['id'];
    $check_sql = "SELECT user_id FROM medicines WHERE id = $medicine_id";
    $check_result = mysqli_query($conn, $check_sql);
    $medicine = mysqli_fetch_assoc($check_result);
    
    if ($medicine && $medicine['user_id'] == $user_id) {
        $sql = "DELETE FROM medicines WHERE id = $medicine_id";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php?message=deleted");
            exit();
        }
    }
}
header("Location: index.php");
exit();
?>
