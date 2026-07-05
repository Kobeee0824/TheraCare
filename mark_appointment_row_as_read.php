<?php
/**
 * API endpoint to mark a specific appointment row as read
 * Updates student_last_viewed_at for a specific appointment ID
 */
session_start();
require_once __DIR__ . '/config.php';

// Only allow logged-in students
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$username = $_SESSION['username'];

// Get appointment ID from request
$input = json_decode(file_get_contents('php://input'), true);
$appointmentId = isset($input['appointment_id']) ? intval($input['appointment_id']) : 0;

if ($appointmentId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid appointment ID']);
    exit;
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Mark this specific appointment as read
$stmt = $conn->prepare("
    UPDATE appointments_tbl 
    SET student_last_viewed_at = NOW() 
    WHERE id = ? AND username = ?
");
$stmt->bind_param("is", $appointmentId, $username);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Appointment marked as read']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to mark appointment as read']);
}

$stmt->close();
$conn->close();

