<?php
/**
 * Authentication & Session Helper File
 * Handles session initialization, user verification, and admin access protection.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if a user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if the logged-in user is an admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Protect pages that require login
function requireLogin($redirectPath = 'login.php') {
    if (!isLoggedIn()) {
        header("Location: " . $redirectPath);
        exit();
    }
}

// Protect admin pages
function requireAdmin($redirectPath = '../login.php') {
    if (!isLoggedIn() || !isAdmin()) {
        header("Location: " . $redirectPath);
        exit();
    }
}

// Safe HTML output helper to prevent XSS
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Get total items count in the shopping cart session
function getCartCount() {
    $count = 0;
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $qty) {
            $count += (int)$qty;
        }
    }
    return $count;
}
?>
