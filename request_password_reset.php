<?php
session_start();
require_once __DIR__ . '/config.php';
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'DB connection failed']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!empty($username) && !empty($email)) {
        // ✅ Check if username + email belong to same user
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->close();

            // 🚫 Prevent duplicate requests if there's already a Pending one
            $dup = $conn->prepare("SELECT id FROM password_reset_requests WHERE username = ? AND email = ? AND status = 'Pending' LIMIT 1");
            $dup->bind_param("ss", $username, $email);
            $dup->execute();
            $dup->store_result();

            if ($dup->num_rows > 0) {
                $dup->close();
                echo json_encode(['status' => 'error', 'message' => 'A pending reset request already exists. Please wait for admin action.']);
            } else {
                $dup->close();
                // ✅ Valid user and no pending request → Insert into requests table
                $insert = $conn->prepare("INSERT INTO password_reset_requests (username, email, request_time, status) VALUES (?, ?, NOW(), 'Pending')");
                $insert->bind_param("ss", $username, $email);

                if ($insert->execute()) {
                    echo json_encode(['status' => 'success', 'message' => 'Your reset request has been submitted.']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to save request.']);
                }
                $insert->close();
            }
        } else {
            // ❌ Username and email do not match
            echo json_encode(['status' => 'error', 'message' => 'Username and email do not match any user.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Username and email are required']);
    }
}
$conn->close();
