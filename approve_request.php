<?php
session_start();
require_once __DIR__ . '/config.php';

// Database connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure only consultants can access this page based on username
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: landing.php');
    exit();
}

// Get the request ID from the URL
if (isset($_GET['id'])) {
    $request_id = $_GET['id'];
    $approved_by = $_SESSION['username']; // Assuming this is the consultant

    $sql = "UPDATE appointments_tbl SET status = 'Accepted', accepted_by = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('si', $approved_by, $request_id); // Fix: only 2 parameters now
    
    if ($stmt->execute()) {
        header('Location: central_request_table.php');
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>
