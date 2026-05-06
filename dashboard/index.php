<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/user-login.php");
    exit();
}

require_once('../config/db.php');

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$sql = "SELECT id, medicine_name, time, notes FROM medicines WHERE user_id = $user_id ORDER BY time ASC";
$result = mysqli_query($conn, $sql);
$medicines = mysqli_fetch_all($result, MYSQLI_ASSOC);

$medicines_json = json_encode($medicines);

$page_title = 'Dashboard - MediCare';
$css_path = '../assets/style.css';
$brand_text = 'MediCare';
$navbar_buttons = [
    ['href' => '../admin/admin.php', 'class' => 'btn btn-outline', 'label' => 'Admin'],
    ['href' => '../auth/logout.php', 'class' => 'btn btn-primary', 'label' => 'Logout'],
];

require_once('../includes/header.php');
?>

    
    <div class="dashboard-header">
        <div class="container">
            <div class="welcome-text">
                <h2>Welcome, <?php echo htmlspecialchars($user_name); ?>! 👋</h2>
                <p>Manage your medicines and stay healthy</p>
            </div>
            <div class="header-actions">
                <a href="add_medicine.php" class="btn btn-primary btn-large">+ Add Medicine</a>
            </div>
        </div>
    </div>

    
    <div class="dashboard-container">
        
        <div>
            <div class="section-header">
                <h2>📋 Your Medicines</h2>
                <span style="color: var(--gray-600); font-size: 0.95rem;">
                    <?php echo count($medicines); ?> medicine(s) scheduled
                </span>
            </div>

            <?php if (count($medicines) > 0): ?>
                <div class="medicines-grid">
                    <?php foreach ($medicines as $medicine): ?>
                        <div class="medicine-card">
                            <div class="medicine-card-header">
                                <h3 class="medicine-name"><?php echo htmlspecialchars($medicine['medicine_name']); ?></h3>
                                <span class="medicine-time"><?php echo htmlspecialchars($medicine['time']); ?></span>
                            </div>
                            
                            <?php if ($medicine['notes']): ?>
                                <p class="medicine-notes">📝 <?php echo htmlspecialchars($medicine['notes']); ?></p>
                            <?php endif; ?>
                            
                            <div class="medicine-actions">
                                <a href="delete_medicine.php?id=<?php echo $medicine['id']; ?>" 
                                   class="btn btn-danger btn-small" 
                                   onclick="return confirm('Are you sure you want to delete this medicine?');">
                                   Delete
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <p>🏥 No medicines added yet.</p>
                    <p>Click the button above to add your first medicine!</p>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="notification-zone">
            <h3>🔔 Notification System</h3>
            <p style="color: var(--gray-600); margin-bottom: 1rem;">Get instant alerts when it's time to take your medicine. Click below to enable notifications.</p>
            
            <button id="enable-notifications-btn" class="btn btn-primary btn-large">Enable Notifications</button>
            
            <div id="notification-status-text" class="notification-status" style="margin-top: 1rem; padding: 0.8rem; background: #f0f0f0; border-radius: 4px; text-align: center;">
                Loading...
            </div>
        </div>
    </div>

    <script>
        const medicinesData = <?php echo $medicines_json; ?>;
        console.log("Medicines data loaded:", medicinesData);
        console.log("Number of medicines:", medicinesData ? medicinesData.length : 0);
    </script>

<?php
$extra_scripts = ['../assets/notifications.js'];
require_once('../includes/footer.php');
?>
