<?php
// Load centralized configuration
require_once __DIR__ . '/config.php';

// Set timezone to Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');

// Error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Create database connection with exception handling
try {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");
    
    // Set MySQL session timezone to match PHP timezone (Asia/Manila = +08:00)
    $conn->query("SET time_zone = '+08:00'");

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed. Please try again later.']);
    exit;
}

// Start secure session
session_start([
    'cookie_lifetime' => 86400, // 1 day
    'cookie_secure' => isset($_SERVER['HTTPS']), // Only send over HTTPS
    'cookie_httponly' => true, // Prevent JavaScript access
    'use_strict_mode' => true // Prevent session fixation
]);

// Check if user is logged in
function requireLogin() {
    if (!isset($_SESSION['username'])) {
        header("Location: landing.php");
        exit();
    }
}
?>
