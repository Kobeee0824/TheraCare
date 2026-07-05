<?php
session_start();
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Database connection
$servername = DB_HOST;
$username = DB_USERNAME;
$password = DB_PASSWORD;
$dbname = DB_NAME;

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]);
    exit;
}

$appointmentId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$notes = $_POST['notes'] ?? '';
$consultant = $_SESSION['username'];

if ($appointmentId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid appointment.']);
    $conn->close();
    exit;
}

$checkStmt = $conn->prepare("SELECT accepted_by, status FROM appointments_tbl WHERE id = ?");
$checkStmt->bind_param("i", $appointmentId);
$checkStmt->execute();
$result = $checkStmt->get_result();
$appointment = $result->fetch_assoc();
$checkStmt->close();

if (!$appointment) {
    echo json_encode(['success' => false, 'message' => 'Appointment not found.']);
    $conn->close();
    exit;
}

if ($appointment['accepted_by'] !== $consultant) {
    echo json_encode(['success' => false, 'message' => 'You do not have permission to update these notes.']);
    $conn->close();
    exit;
}

$allowedStatuses = ['accepted', 'completed'];

if (!in_array(strtolower($appointment['status']), $allowedStatuses, true)) {
    echo json_encode(['success' => false, 'message' => 'Cannot edit counseling notes for this appointment status.']);
    $conn->close();
    exit;
}

$stmt = $conn->prepare("UPDATE appointments_tbl SET counseling_notes = ? WHERE id = ?");
$stmt->bind_param("si", $notes, $appointmentId);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>

