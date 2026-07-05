<?php
session_start();
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

// Allow consultants to fetch profile details for viewing
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (isset($_GET['id']) || isset($_GET['username'])) {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    if ($conn->connect_errno) {
        echo json_encode(['success' => false, 'message' => 'DB error']);
        exit;
    }

    if (isset($_GET['username']) && $_GET['username'] !== '') {
        $username = $_GET['username'];
        $stmt = $conn->prepare("SELECT id, username, first_name, middle_name, last_name, email, grade_level, section, user_type FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
    } else {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT id, username, first_name, middle_name, last_name, email, grade_level, section, user_type FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
    }
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result) {
        echo json_encode(['success' => true, 'user' => $result]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Missing user ID']);
}
?>
