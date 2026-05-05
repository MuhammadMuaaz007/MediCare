<?php
// Admin Login - Modern Design

session_start();

$admin_password = 'admin123';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_password = $_POST['admin_password'];
    
    if ($entered_password === $admin_password) {
        $_SESSION['admin'] = true;
        header("Location: ../admin/admin.php");
        exit();
    } else {
        $error = "Invalid admin password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - MediCare</title>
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
                <a href="../index.php" class="btn btn-outline">Back Home</a>
            </div>
        </div>
    </nav>

    <!-- ADMIN LOGIN FORM -->
    <div class="form-container">
        <h1>🔐 Admin Login</h1>
        <p class="form-subtitle">Admin panel access. Enter the admin password.</p>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="admin_password">Admin Password</label>
                <input type="password" id="admin_password" name="admin_password" required placeholder="Enter admin password">
            </div>
            
            <button type="submit" class="btn btn-primary btn-large" style="width: 100%; margin-top: 1rem;">Access Admin Panel</button>
        </form>
        
        <div class="form-link">
            <a href="../index.php" style="color: var(--gray-600);">← Back to home</a>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--gray-200); text-align: center; color: var(--gray-600); font-size: 0.85rem;">
        </div>
    </div>
</body>
</html>
