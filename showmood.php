<?php
require_once 'includes.php';

if (empty($_SESSION['username'])) {
    http_response_code(401);
    die(json_encode(['error' => 'User not authenticated']));
}

if (!isset($_GET['id'])) {
    http_response_code(400);
    die(json_encode(['error' => 'Missing entry ID']));
}


$entry_id = (int)$_GET['id'];
$username = $_SESSION['username'];

// Get the mood entry from database
$stmt = $conn->prepare("SELECT * FROM mood_entries WHERE id = ? AND username = ?");
$stmt->bind_param("is", $entry_id, $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    die(json_encode(['error' => 'Mood entry not found']));
}

$entry = $result->fetch_assoc();
header('Content-Type: application/json');
echo json_encode($entry);