<?php
/**
 * API endpoint to get count of pending consultation requests
 * Returns JSON with count of pending appointments
 */
session_start();
require_once __DIR__ . '/config.php';

// Only allow logged-in users (consultants)
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['count' => 0]);
    exit;
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    echo json_encode(['count' => 0, 'error' => 'Database connection failed']);
    exit;
}

// Count pending requests
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM appointments_tbl WHERE status = ?");
$status = 'pending';
$stmt->bind_param("s", $status);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$count = (int)$row['count'];

$stmt->close();
$conn->close();

header('Content-Type: application/json');
echo json_encode(['count' => $count]);

