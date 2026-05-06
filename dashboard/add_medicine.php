<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
require_once('../config/db.php');

$user_id = $_SESSION['user_id'];
$error_msg = '';
$success_msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $medicine_name = trim($_POST['medicine_name']);
    $time = $_POST['time'];
    $notes = trim($_POST['notes']);
    if (empty($medicine_name) || empty($time)) {
        $error_msg = "Medicine name and time are required!";
    } else {
        $sql = "INSERT INTO medicines (user_id, medicine_name, time, notes) 
                VALUES ($user_id, '$medicine_name', '$time', '$notes')";
        
        if (mysqli_query($conn, $sql)) {
            $success_msg = "Medicine added successfully! <a href='index.php'>Back to dashboard</a>";
        } else {
            $error_msg = "Error: " . mysqli_error($conn);
        }
    }
}

$page_title = 'Add Medicine - MediCare';
$css_path = '../assets/style.css';
$brand_text = 'MediCare';
$navbar_buttons = [
    ['href' => 'index.php', 'class' => 'btn btn-outline', 'label' => 'Back to Dashboard'],
];

require_once('../includes/header.php');
?>

    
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
<?php require_once('../includes/footer.php'); ?>
