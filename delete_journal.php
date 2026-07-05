<?php
session_start();
require_once __DIR__ . '/config.php';

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) exit('DB Error');

$id = $_POST['id'] ?? '';
$username = $_SESSION['username'] ?? '';

if ($id === '' || $username === '') exit('Missing data');

$stmt = $conn->prepare("DELETE FROM journals WHERE id = ? AND username = ?");
$stmt->bind_param("is", $id, $username);
$stmt->execute();

echo $stmt->affected_rows > 0 ? "success" : "fail";
$conn->close();
?>
