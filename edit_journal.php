<?php
session_start();
require_once __DIR__ . '/config.php';

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) exit('DB Error');

$id = $_POST['id'] ?? '';
$title = $_POST['title'] ?? '';
$body = $_POST['body'] ?? '';
$username = $_SESSION['username'] ?? '';

if ($id === '' || $title === '' || $body === '' || $username === '') {
  exit('Missing fields');
}

$stmt = $conn->prepare("UPDATE journals SET title=?, body=? WHERE id=? AND username=?");
$stmt->bind_param("ssis", $title, $body, $id, $username);
$stmt->execute();

echo $stmt->affected_rows > 0 ? "success" : "fail";
$conn->close();
?>
