<?php
/**
 * Database Configuration File
 * Handles database connection and general settings
 */

// Database Connection Details
define('DB_SERVER', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'estore_db');

// Establish Connection
$conn = new mysqli(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set Character Set
$conn->set_charset("utf8");

// Application Settings
define('SITE_NAME', 'E-Store');
define('SITE_URL', 'http://localhost/final_project/');

// Session Start
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}
?>
