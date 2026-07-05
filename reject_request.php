<?php
session_start();
require_once __DIR__ . '/config.php';

// Database connection
$servername = DB_HOST;
$username = DB_USERNAME;
$password = DB_PASSWORD;
$dbname = DB_NAME;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure only consultants can access this page
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: landing.php');
    exit();
}

// Get the request ID and reason from the URL
if (isset($_GET['id']) && isset($_GET['reason'])) {
    $request_id = $_GET['id'];
    $reason = trim($_GET['reason']);
    $handled_by = $_SESSION['username']; // Get the consultant's username

    // Update the status, reason, accepted_by, and dateUpdated
    $sql = "UPDATE appointments_tbl SET status = 'Rejected', rejection_reason = ?, accepted_by = ?, dateUpdated = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $reason, $handled_by, $request_id);

    if ($stmt->execute()) {
        header('Location: central_request_table.php');
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    echo "Missing request ID or reason.";
}

$conn->close();
?>
