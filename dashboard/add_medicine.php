<?php
// Add Medicine Page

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
$error_msg = '';
$success_msg = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $medicine_name = trim($_POST['medicine_name']);
    $time = $_POST['time'];
    $notes = trim($_POST['notes']);
    
    // Validation
    if (empty($medicine_name) || empty($time)) {
        $error_msg = "Medicine name and time are required!";
    } else {
        // Insert medicine into database
        $sql = "INSERT INTO medicines (user_id, medicine_name, time, notes) 
                VALUES ($user_id, '$medicine_name', '$time', '$notes')";
        
        if (mysqli_query($conn, $sql)) {
            $success_msg = "Medicine added successfully! <a href='index.php'>Back to dashboard</a>";
        } else {
            $error_msg = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medicine - MediCare</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1 class="logo">💊 MediCare</h1>
            </div>
            <div class="nav-buttons">
                <a href="index.php" class="btn btn-outline">Back to Dashboard</a>
            </div>
        </div>
    </nav>

    <!-- ADD MEDICINE FORM -->
    <div class="form-container">
        <h1>Add New Medicine</h1>
        <p class="form-subtitle">Add a medicine to your schedule and get timely reminders.</p>
        
        <?php if ($error_msg): ?>
            <div class="alert alert-error"><?php echo $error_msg; ?></div>
        <?php endif; ?>
        
        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="medicine_name">Medicine Name</label>
                    <input type="text" id="medicine_name" name="medicine_name" required placeholder="e.g., Aspirin">
                </div>
                
                <div class="form-group">
                    <label for="time">Time (HH:MM - 24 hour format)</label>
                    <input type="time" id="time" name="time" required>
                </div>
                
                <div class="form-group">
                    <label for="notes">Notes (Optional)</label>
                    <textarea id="notes" name="notes" placeholder="e.g., Take with food, After meals" rows="3"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Medicine</button>
                    <a href="index.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
