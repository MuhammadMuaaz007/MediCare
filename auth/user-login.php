<?php

require_once('../config/db.php');

$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error_msg = "Email and password are required!";
    } else {
        $sql = "SELECT id, name, password FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                
                header("Location: ../dashboard/index.php");
                exit();
            } else {
                $error_msg = "Invalid password!";
            }
        } else {
            $error_msg = "Email not found!";
        }
    }
}

$page_title = 'User Login - MediCare';
$css_path = '../assets/style.css';
$brand_text = 'MediCare';
$navbar_buttons = [
    ['href' => '../index.php', 'class' => 'btn btn-outline', 'label' => 'Back Home'],
];

require_once('../includes/header.php');
?>

    
    <div class="form-container">
        <h1>User Login</h1>
        <p class="form-subtitle">Welcome back! Please log in to your account.</p>
        
        <?php if ($error_msg): ?>
            <div class="alert alert-error"><?php echo $error_msg; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-large" style="width: 100%; margin-top: 1rem;">Login</button>
        </form>
        
        <div class="form-link">
            Don't have an account? <a href="register.php">Sign up here</a>
        </div>
        
        <div class="form-link">
            <a href="../index.php" style="color: var(--gray-600);">← Back to home</a>
        </div>
    </div>
<?php require_once('../includes/footer.php'); ?>
