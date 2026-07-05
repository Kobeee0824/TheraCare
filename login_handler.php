<?php
// login_handler.php
session_start();
header('Content-Type: application/json');

// Include configuration
require_once 'config.php';

// Debug: Check if session is working
error_log("Session ID: " . session_id());

// Database connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_errno) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to connect to database: ' . $conn->connect_error]);
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing username or password.']);
    exit;
}

// Prepare and execute query
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to prepare statement.']);
    exit;
}

$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // Check if the user is archived
    if ($row['is_archived'] == 1) {
        echo json_encode(['status' => 'error', 'message' => 'Your account has been disabled. Please contact the administrator.']);
        exit;
    }
    
    // Verify password
    if (password_verify($password, $row['password'])) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $row['username'];
        $_SESSION['user_type'] = $row['user_type'] ?? 'user';
        $_SESSION['is_default_password'] = $row['is_default_password'];
        
        $is_default_password = $row['is_default_password'];
        
        // Debug: Log session data
        error_log("Login successful for: " . $username . ", type: " . $row['user_type'] . ", default_password: " . $is_default_password);
        
        echo json_encode([
            'status' => 'success',
            'username' => $row['username'],
            'user_type' => $row['user_type'],
            'session_id' => session_id(),
            'is_default_password' => $is_default_password,
            'requires_password_change' => $is_default_password == 1
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Incorrect password.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'User not found.']);
}

$stmt->close();
$conn->close();
exit;
?>
