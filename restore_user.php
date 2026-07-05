<?php
session_start();
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$userId = intval($data['id']);

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_errno) {
    echo json_encode(['success' => false, 'message' => 'DB error']);
    exit;
}

$stmt = $conn->prepare("UPDATE users SET is_archived = 0 WHERE id = ?");
$stmt->bind_param("i", $userId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'User restored successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to restore user.']);
}

$stmt->close();
$conn->close();
?>
