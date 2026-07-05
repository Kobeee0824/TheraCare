<?php
session_start();
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

$consultant = $_SESSION['username'] ?? null;
if (!$consultant) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing consultant session']);
    exit();
}

$appointmentId = isset($_POST['appointment_id']) ? intval($_POST['appointment_id']) : 0;
$action = isset($_POST['action']) ? strtolower(trim($_POST['action'])) : '';

if ($appointmentId <= 0 || !in_array($action, ['attended', 'no_show'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit();
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB connection failed']);
    exit();
}

// Verify user exists (align with central_request_table.php which uses users table)
$stmt = $conn->prepare("SELECT 1 FROM users WHERE username = ?");
$stmt->bind_param('s', $consultant);
$stmt->execute();
$isUser = $stmt->get_result()->fetch_row();
if (!$isUser) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Forbidden (not a valid user)']);
    $conn->close();
    exit();
}

// Load the appointment
$stmt = $conn->prepare("SELECT id, status, accepted_by FROM appointments_tbl WHERE id = ?");
$stmt->bind_param('i', $appointmentId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Appointment not found']);
    $conn->close();
    exit();
}

if (strtolower($row['status']) !== 'accepted') {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'Only accepted appointments can be closed']);
    $conn->close();
    exit();
}

// Only the consultant who accepted can close it
if (!empty($row['accepted_by']) && strtolower($row['accepted_by']) !== strtolower($consultant)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Only the accepting consultant can update attendance']);
    $conn->close();
    exit();
}

$now = date('Y-m-d H:i:s');
if ($action === 'attended') {
    $upd = $conn->prepare("UPDATE appointments_tbl SET status = 'Completed', attended_marked_at = ? WHERE id = ?");
    $upd->bind_param('si', $now, $appointmentId);
} else {
    $upd = $conn->prepare("UPDATE appointments_tbl SET status = 'No-Show', no_show_marked_at = ? WHERE id = ?");
    $upd->bind_param('si', $now, $appointmentId);
}

$ok = $upd->execute();
if ($ok) {
    echo json_encode(['success' => true, 'status' => $action === 'attended' ? 'Completed' : 'No-Show']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to update status']);
}

$conn->close();
?>

