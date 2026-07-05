<?php
// get_journals.php
session_start();
require_once __DIR__ . '/config.php';

// Set timezone to match server/location
date_default_timezone_set('Asia/Manila');

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
  die(json_encode([]));
}

$username = $_SESSION['username'] ?? '';

if ($username === '') {
  echo json_encode([]); // User not logged in
  exit;
}

$stmt = $conn->prepare("SELECT * FROM journals WHERE username = ? ORDER BY created_at DESC");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$entries = [];
while ($row = $result->fetch_assoc()) {
  // Convert UTC timestamp from database to Asia/Manila timezone
  $dt = new DateTime($row['created_at'], new DateTimeZone('UTC'));
  $dt->setTimezone(new DateTimeZone('Asia/Manila'));
  $row['created_at'] = $dt->format('Y-m-d H:i:s');
  $entries[] = $row;
}

echo json_encode($entries);
$conn->close();
?>
