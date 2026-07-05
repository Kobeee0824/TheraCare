<?php
session_start();
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$appointmentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($appointmentId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid appointment.']);
    exit;
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]);
    exit;
}

$stmt = $conn->prepare("SELECT counseling_notes, accepted_by FROM appointments_tbl WHERE id = ?");
$stmt->bind_param("i", $appointmentId);
$stmt->execute();
$result = $stmt->get_result();
$appointment = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$appointment) {
    echo json_encode(['success' => false, 'message' => 'Appointment not found.']);
    exit;
}

echo json_encode([
    'success' => true,
    'notes' => $appointment['counseling_notes'] ?? '',
    'accepted_by' => $appointment['accepted_by'] ?? ''
]);
?>

