<?php
/**
 * Database Configuration File
 * Project: GLOW BEAUTY - University Web Development Project
 * Compatible with XAMPP (MySQL/MariaDB) on Ubuntu Linux
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP MySQL password is empty
define('DB_NAME', 'glow_beauty');

// Create connection using MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error . 
        "<br>Please make sure MySQL is running in XAMPP and the database 'glow_beauty' has been imported.");
}

// Set charset to utf8mb4 for full character support
$conn->set_charset("utf8mb4");
?>
