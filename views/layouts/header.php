<?php
// Prevent caching of pages that require authentication
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../src/Config/Database.php';

use HomelyStores\Config\Database;

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isProfileComplete() {
    if (!isLoggedIn() || isAdmin()) {
        return true; // Admins don't need profile completion
    }
    
    // Get database connection
    $conn = Database::getInstance()->getConnection();
    
    if (!$conn) {
        return true; // If no connection, allow access
    }
    
    // Check if column exists before querying
    $check_query = "SHOW COLUMNS FROM users LIKE 'profile_completed'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (!$check_result || mysqli_num_rows($check_result) == 0) {
        // Column doesn't exist yet - database not migrated
        return true; // Allow access until migration is done
    }
    
    $query = "SELECT profile_completed FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        return true; // If query fails, allow access
    }
    
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    
    return $user && $user['profile_completed'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomelyStores - Fresh Baked Goodness</title>
    <link rel="stylesheet" href="/HomelyStores/assets/css/style.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Add Razorpay script -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <a href="/HomelyStores">HomelyStores</a>
            </div>
            <ul class="nav-links">
                <li><a href="/HomelyStores">Home</a></li>
                <li><a href="/HomelyStores/products.php">Products</a></li>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="/HomelyStores/admin/dashboard.php">Admin Dashboard</a></li>
                    <?php else: ?>
                        <?php if (!isProfileComplete()): ?>
                            <li><a href="/HomelyStores/complete_profile.php" class="profile-incomplete">
                                <i class="fas fa-exclamation-triangle"></i> Complete Profile
                            </a></li>
                        <?php endif; ?>
                        <li><a href="/HomelyStores/wishlist.php"><i class="fas fa-heart"></i> Wishlist</a></li>
                        <li><a href="/HomelyStores/orders.php"><i class="fas fa-shopping-bag"></i> My Orders</a></li>
                        <li><a href="/HomelyStores/complete_profile.php"><i class="fas fa-user-circle"></i> Profile</a></li>
                    <?php endif; ?>
                <?php endif; ?>
                <li><a href="/HomelyStores/about.php">About</a></li>
                <li><a href="/HomelyStores/contact.php">Contact</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="/HomelyStores/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="/HomelyStores/login.php">Login</a></li>
                    <li><a href="/HomelyStores/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main>