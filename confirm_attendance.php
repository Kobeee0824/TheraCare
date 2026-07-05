<?php
session_start();
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

$username = $_SESSION['username'] ?? null;
if (!$username) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing username session']);
    exit();
}

$appointmentId = isset($_POST['appointment_id']) ? intval($_POST['appointment_id']) : 0;
if ($appointmentId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid appointment id']);
    exit();
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB connection failed']);
    exit();
}

// Ensure this appointment belongs to the logged in student and is accepted
$stmt = $conn->prepare("SELECT id, username, status, datepicked, timeslot, confirmed_at FROM appointments_tbl WHERE id = ? AND username = ?");
$stmt->bind_param('is', $appointmentId, $username);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();

if (!$row) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Appointment not found']);
    $conn->close();
    exit();
}

if (strtolower($row['status']) !== 'accepted') {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'Only accepted appointments can be confirmed']);
    $conn->close();
    exit();
}

// Mark confirmation
$now = date('Y-m-d H:i:s');
$upd = $conn->prepare("UPDATE appointments_tbl SET confirmed_at = ? WHERE id = ?");
$upd->bind_param('si', $now, $appointmentId);
$ok = $upd->execute();

if ($ok) {
    echo json_encode(['success' => true, 'confirmed_at' => $now]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to confirm attendance']);
}

$conn->close();
?>

