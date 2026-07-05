<?php
session_start();
require_once __DIR__ . '/config.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: landing.php');
    exit();
}

// Get the appointment ID and reason from URL parameters
$appointmentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$reason = isset($_GET['reason']) ? trim($_GET['reason']) : '';

if ($appointmentId <= 0 || empty($reason)) {
    header('Location: central_request_table.php?error=invalid_parameters');
    exit();
}

// Database connection
$servername = DB_HOST;
$username = DB_USERNAME;
$password = DB_PASSWORD;
$dbname = DB_NAME;

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Check if the appointment exists and is accepted
    $stmt = $conn->prepare("SELECT * FROM appointments_tbl WHERE id = ? AND status = 'accepted'");
    $stmt->bind_param("i", $appointmentId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Appointment not found or not in accepted status");
    }
    
    $appointment = $result->fetch_assoc();
    
    // Update the appointment status to 'cancelled' and add cancellation reason
    $updateStmt = $conn->prepare("UPDATE appointments_tbl SET status = 'cancelled', cancellation_reason = ?, dateUpdated = NOW() WHERE id = ?");
    $updateStmt->bind_param("si", $reason, $appointmentId);
    
    if ($updateStmt->execute()) {
        // Redirect back to central request table with success message
        header('Location: central_request_table.php?success=cancelled');
    } else {
        throw new Exception("Failed to update appointment status");
    }
    
    $updateStmt->close();
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    // Redirect back with error message
    header('Location: central_request_table.php?error=' . urlencode($e->getMessage()));
}
exit();
?>
