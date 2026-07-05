<?php
/**
 * API endpoint to mark all appointments as read for the logged-in student
 * Updates student_last_viewed_at to current timestamp for all their appointments
 */
session_start();
require_once __DIR__ . '/config.php';

// Only allow logged-in students
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$username = $_SESSION['username'];

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Mark all appointments as read by updating student_last_viewed_at to current timestamp
$stmt = $conn->prepare("
    UPDATE appointments_tbl 
    SET student_last_viewed_at = NOW() 
    WHERE username = ?
");
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Appointments marked as read']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to mark appointments as read']);
}

$stmt->close();
$conn->close();

