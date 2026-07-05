<?php
session_start();
header('Content-Type: application/json');

// Include configuration
require_once 'config.php';
require_once 'src/Utils.php';

use TheraCare\Utils;

if (!isset($_SESSION['logged_in']) || ($_SESSION['user_type'] ?? '') !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit();
}

$required = ['username', 'lastname', 'firstname', 'email', 'role'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        echo json_encode(['success' => false, 'message' => "Field $field is required"]);
        exit();
    }
}

// Check if custom password is provided
$customPassword = $data['custom_password'] ?? null;

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_errno) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Use custom password if provided, otherwise generate unique password
if (!empty($customPassword)) {
    $defaultPassword = $customPassword;
} else {
    // Generate unique password that meets policy requirements
    $defaultPassword = Utils::generateRandomPassword(12);
}

$hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, last_name, first_name, middle_name, email, grade_level, section, user_type, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param(
    "sssssssss",
    $data['username'],
    $data['lastname'],
    $data['firstname'],
    $data['middlename'],
    $data['email'],
    $data['grade'],
    $data['section'],
    $data['role'],
    $hashedPassword
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true, 
        'message' => "User added successfully!",
        'generated_password' => $defaultPassword,
        'username' => $data['username'],
        'name' => $data['firstname'] . ' ' . $data['lastname'],
        'user_type' => $data['role']
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add user. Maybe the username/email already exists.']);
}

$stmt->close();
$conn->close();
?>
