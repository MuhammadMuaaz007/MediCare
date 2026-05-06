<?php


session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard/index.php");
    exit();
}

$page_title = 'MediCare Reminder - Smart Health-Tech';
$css_path = 'assets/style.css';
$brand_text = 'MediCare';
$navbar_buttons = [
    ['href' => 'auth/user-login.php', 'class' => 'btn btn-outline', 'label' => 'User Login'],
    ['href' => 'auth/admin-login.php', 'class' => 'btn btn-outline', 'label' => 'Admin'],
    ['href' => 'auth/register.php', 'class' => 'btn btn-primary', 'label' => 'Sign Up'],
];

$show_footer = true;
$footer_text = '&copy; 2026 MediCare Reminder. All rights reserved. | Smart Health-Tech Solution';

require_once('includes/header.php');
?>

    
    <section class="hero">
        <div class="container hero-content">
            <div class="hero-text">
                <h1 class="hero-title">Never Miss Your Medicine Again</h1>
                <p class="hero-subtitle">Smart reminders, timely notifications, and health tracking all in one place. Take control of your health with MediCare.</p>
                <a href="auth/register.php" class="btn btn-primary btn-large">Get Started Free</a>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=500&h=500&fit=crop" alt="Healthcare">
            </div>
        </div>
    </section>

    
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Choose MediCare?</h2>
            <div class="features-grid">
                
                <div class="feature-card">
                    <div class="feature-icon">🔔</div>
                    <h3>Timely Notifications</h3>
                    <p>Get instant browser and sound alerts at the exact time you need to take your medicine. Never forget again!</p>
                </div>

                
                <div class="feature-card">
                    <div class="feature-icon">⏰</div>
                    <h3>Easy Scheduling</h3>
                    <p>Add your medicines in seconds. Set custom times and add personal notes for each medication.</p>
                </div>

                
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure & Private</h3>
                    <p>Your health data is encrypted and private. Full user authentication and secure database storage.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="how-it-works">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div class="steps-grid">
                <div class="step">
                    <div class="step-number">1</div>
                    <h4>Create Account</h4>
                    <p>Sign up in 30 seconds with your email</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h4>Add Medicines</h4>
                    <p>Add your medications and set reminder times</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h4>Get Reminders</h4>
                    <p>Receive notifications at the right moment</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h4>Stay Healthy</h4>
                    <p>Never miss a dose again!</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Take Control of Your Health?</h2>
            <p>Join thousands of users who never miss their medications</p>
            <a href="auth/register.php" class="btn btn-primary btn-large">Sign Up Now</a>
        </div>
    </section>

<?php require_once('includes/footer.php'); ?>
