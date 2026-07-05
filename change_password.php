<?php
session_start();
header('Content-Type: application/json');

// Include configuration
require_once 'config.php';
require_once __DIR__ . '/vendor/autoload.php';

use TheraCare\Utils;

// Database connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_errno) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to connect to database: ' . $conn->connect_error]);
    exit;
}

// Validate POST parameters
if (!isset($_POST['username']) || !isset($_POST['new_password'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
    exit;
}

$username = $_POST['username'];
$raw_new_password = $_POST['new_password'];

// Enforce strong password server-side
if (!Utils::isStrongPassword($raw_new_password)) {
    echo json_encode(['status' => 'error', 'message' => 'Weak password. Must be 8+ chars with uppercase, lowercase, and a digit.']);
    exit;
}

$new_password = password_hash($raw_new_password, PASSWORD_DEFAULT);

// Update password and set is_default_password = 0
$stmt = $conn->prepare("UPDATE users SET password = ?, is_default_password = 0 WHERE username = ?");
if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to prepare statement']);
    exit;
}
$stmt->bind_param('ss', $new_password, $username);
if (!$stmt->execute()) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to update password: ' . $stmt->error]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Clear default password flag in the current session to avoid re-prompt
$_SESSION['is_default_password'] = 0;

// Retrieve user type for proper redirect
$stmt = $conn->prepare("SELECT user_type FROM users WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$conn->close();

if ($user) {
    switch ($user['user_type']) {
        case 'staff':
            $redirect_url = 'consultant.php';
            break;
        case 'admin':
            $redirect_url = 'admin_dashboard.php';
            break;
        case 'student':
        default:
            $redirect_url = 'home.php';
            break;
    }

    echo json_encode(['status' => 'success', 'redirect_url' => $redirect_url]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'User not found']);
}
exit;
?>
