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
    die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
}

// Get data from POST
$appointmentId = $_POST['id'];
$notes = $_POST['notes'];
$recommendFollowup = isset($_POST['recommend_followup']) ? (int)$_POST['recommend_followup'] : 0;
$recommendFollowup = $recommendFollowup === 1 ? 1 : 0;
$consultant = $_SESSION['username'];

// Check if the consultant has permission to edit this appointment
$checkStmt = $conn->prepare("SELECT accepted_by, status FROM appointments_tbl WHERE id = ?");
$checkStmt->bind_param("i", $appointmentId);
$checkStmt->execute();
$result = $checkStmt->get_result();
$appointment = $result->fetch_assoc();
$checkStmt->close();

// Verify permissions
if (!$appointment) {
    echo json_encode(['success' => false, 'message' => 'Appointment not found']);
    exit;
}

if ($appointment['accepted_by'] !== $consultant) {
    echo json_encode(['success' => false, 'message' => 'You do not have permission to edit this appointment']);
    exit;
}

if (!in_array(strtolower($appointment['status']), ['accepted', 'completed'])) {
    echo json_encode(['success' => false, 'message' => 'Cannot edit notes for this appointment status']);
    exit;
}

// Update the appointment with diagnosis notes
$stmt = $conn->prepare("UPDATE appointments_tbl SET diagnosis_notes = ?, diagnosis_by = ?, recommend_followup = ?, status = 'Completed' WHERE id = ?");
$stmt->bind_param("ssii", $notes, $consultant, $recommendFollowup, $appointmentId);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>