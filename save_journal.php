<?php
// save_journal.php
session_start();
require_once __DIR__ . '/config.php';

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
  echo json_encode(['success' => false, 'error' => 'Connection failed']);
  exit;
}

$title = $_POST['title'] ?? '';
$body = $_POST['body'] ?? '';
$username = $_SESSION['username'] ?? '';

if ($title === '' || $body === '' || $username === '') {
  echo json_encode(['success' => false, 'error' => 'Missing fields or not logged in']);
  exit;
}

$stmt = $conn->prepare("INSERT INTO journals (username, title, body) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $title, $body);
$stmt->execute();

if ($stmt->affected_rows > 0) {
  $id = $stmt->insert_id;
  $result = $conn->query("SELECT * FROM journals WHERE id = $id");
  $entry = $result->fetch_assoc();

  echo json_encode(['success' => true, 'data' => $entry]);
} else {
  echo json_encode(['success' => false]);
}

$conn->close();
?>

