<?php
// Admin Panel - View all users and medicines

// Admin password (hardcoded for simplicity)
$admin_password = 'admin123';
$is_admin = false;

// Start session
session_start();

// Handle admin login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_password = $_POST['admin_password'];
    
    if ($entered_password === $admin_password) {
        $_SESSION['admin'] = true;
        $is_admin = true;
    } else {
        $error = "Invalid admin password!";
    }
}

// Check if user is logged in as admin
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    $is_admin = true;
}

// If not admin, show login form
if (!$is_admin) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Panel - Medicine Reminder</title>
        <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
        <div class="container">
            <div class="auth-box">
                <h1>Admin Login</h1>
                
                <?php if (isset($error)): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="admin_password">Admin Password:</label>
                        <input type="password" id="admin_password" name="admin_password" required>
                    </div>
                    
                    <button type="submit" class="btn">Login as Admin</button>
                    <p><a href="../index.php">Back to Home</a></p>
                </form>
            </div>
        </div>
    </body>
    </html>
    <?php
} else {
    // Admin is logged in - show admin panel
    require_once('../config/db.php');
    
    // Handle delete user
    if (isset($_GET['delete_user'])) {
        $user_id = $_GET['delete_user'];
        
        // Delete user's medicines first
        mysqli_query($conn, "DELETE FROM medicines WHERE user_id = $user_id");
        
        // Delete user
        mysqli_query($conn, "DELETE FROM users WHERE id = $user_id");
        
        header("Location: admin.php");
        exit();
    }
    
    // Handle delete medicine
    if (isset($_GET['delete_medicine'])) {
        $medicine_id = $_GET['delete_medicine'];
        mysqli_query($conn, "DELETE FROM medicines WHERE id = $medicine_id");
        
        header("Location: admin.php");
        exit();
    }
    
    // Fetch all users
    $users_sql = "SELECT id, name, email FROM users ORDER BY id DESC";
    $users_result = mysqli_query($conn, $users_sql);
    $users = mysqli_fetch_all($users_result, MYSQLI_ASSOC);
    
    // Fetch all medicines with user info
    $medicines_sql = "SELECT m.id, m.medicine_name, m.time, m.notes, u.name, u.email 
                      FROM medicines m 
                      JOIN users u ON m.user_id = u.id 
                      ORDER BY m.id DESC";
    $medicines_result = mysqli_query($conn, $medicines_sql);
    $medicines = mysqli_fetch_all($medicines_result, MYSQLI_ASSOC);
    
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Panel - MediCare</title>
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
                    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </nav>

        <!-- ADMIN HEADER -->
        <div class="dashboard-header">
            <div class="container">
                <h1>👨‍💼 Admin Control Panel</h1>
                <p>Manage users and medicines across the platform</p>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="container" style="padding: 2rem 1rem;">
            <!-- Users Section -->
            <div style="margin-bottom: 3rem;">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <h2 style="margin: 0; color: var(--gray-900);">👥 All Users</h2>
                    <span style="background: var(--primary-light); color: var(--primary); padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 600;"><?php echo count($users); ?></span>
                </div>
                
                <?php if (count($users) > 0): ?>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Registered</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><strong><?php echo $user['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><em style="color: var(--gray-500);">User</em></td>
                                        <td>
                                            <a href="admin.php?delete_user=<?php echo $user['id']; ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Delete this user and all their medicines? This cannot be undone.');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="background: var(--gray-50); padding: 2rem; border-radius: 0.75rem; text-align: center; color: var(--gray-500);">
                        <p>No users found.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Medicines Section -->
            <div>
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <h2 style="margin: 0; color: var(--gray-900);">💊 All Medicines</h2>
                    <span style="background: var(--primary-light); color: var(--primary); padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 600;"><?php echo count($medicines); ?></span>
                </div>
                
                <?php if (count($medicines) > 0): ?>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Medicine</th>
                                    <th>Time</th>
                                    <th>Notes</th>
                                    <th>User</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($medicines as $medicine): ?>
                                    <tr>
                                        <td><strong><?php echo $medicine['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($medicine['medicine_name']); ?></td>
                                        <td>
                                            <span class="time-badge"><?php echo htmlspecialchars($medicine['time']); ?></span>
                                        </td>
                                        <td><?php echo htmlspecialchars(substr($medicine['notes'], 0, 60)); ?></td>
                                        <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                                        <td>
                                            <a href="admin.php?delete_medicine=<?php echo $medicine['id']; ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Delete this medicine?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="background: var(--gray-50); padding: 2rem; border-radius: 0.75rem; text-align: center; color: var(--gray-500);">
                        <p>No medicines found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <style>
            .table-responsive {
                overflow-x: auto;
                margin-bottom: 2rem;
            }

            .admin-table {
                width: 100%;
                border-collapse: collapse;
                background: white;
                border-radius: 0.75rem;
                overflow: hidden;
                box-shadow: var(--shadow-sm);
                border: 1px solid var(--gray-200);
            }

            .admin-table th {
                background: var(--primary);
                color: white;
                padding: 1rem;
                text-align: left;
                font-weight: 600;
                font-size: 0.9rem;
            }

            .admin-table td {
                padding: 1rem;
                border-bottom: 1px solid var(--gray-200);
                color: var(--gray-700);
            }

            .admin-table tbody tr:hover {
                background: var(--gray-50);
            }

            .admin-table tbody tr:last-child td {
                border-bottom: none;
            }

            .time-badge {
                background: var(--primary-light);
                color: var(--primary);
                padding: 0.35rem 0.85rem;
                border-radius: 2rem;
                font-size: 0.875rem;
                font-weight: 600;
            }

            .btn-sm {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }

            @media (max-width: 768px) {
                .admin-table {
                    font-size: 0.85rem;
                }

                .admin-table th,
                .admin-table td {
                    padding: 0.75rem 0.5rem;
                }

                .btn-sm {
                    padding: 0.4rem 0.7rem;
                    font-size: 0.75rem;
                }

                .container {
                    padding: 1rem 0.5rem !important;
                }
            }
        </style>
    </body>
    </html>
    <?php
}
?>
