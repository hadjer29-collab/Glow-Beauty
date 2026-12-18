<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function requireLogin($loginPage = 'login.php') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: " . $loginPage);
        exit();
    }
}

// Check if user is an admin
function requireAdmin($loginPage = '../login.php') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: " . $loginPage);
        exit();
    }

    if (!isset($_SESSION['user_role']) ||
        $_SESSION['user_role'] !== 'admin') {

        header("Location: ../index.php");
        exit();
    }
}

?>