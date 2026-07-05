<?php
session_start();
header('Content-Type: application/json');

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors, return as JSON

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/send_email.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'DB connection failed']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Function to generate 8-character random password (letters + numbers only)
    function generateRandomPassword($length = 8) {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        $password = '';
        $maxIndex = strlen($chars) - 1;
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, $maxIndex)];
        }
        return $password;
    }

    $newPassword = generateRandomPassword(8); // new plain password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // ✅ Get username & email from request
    $stmt = $conn->prepare("SELECT username, email FROM password_reset_requests WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($username, $email);
    $stmt->fetch();
    $stmt->close();

    if (!$username || !$email) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid reset request']);
        exit();
    }

    // Get user's name for email (get full name from users table)
    $stmtName = $conn->prepare("SELECT first_name, last_name FROM users WHERE username = ? AND email = ? LIMIT 1");
    $stmtName->bind_param("ss", $username, $email);
    $stmtName->execute();
    $stmtName->bind_result($first_name, $last_name);
    $stmtName->fetch();
    $stmtName->close();
    
    // Determine recipient name for email
    $recipientName = $username; // Default to username
    if (!empty($first_name) && !empty($last_name)) {
        $recipientName = trim($first_name . ' ' . $last_name);
    } elseif (!empty($first_name)) {
        $recipientName = $first_name;
    }

    // ✅ Update user's actual password in `users` table and mark as default to force change on next login
    $updateUser = $conn->prepare("UPDATE users SET password = ?, is_default_password = 1 WHERE username = ? AND email = ?");
    $updateUser->bind_param("sss", $hashedPassword, $username, $email);
    $userUpdated = $updateUser->execute();
    $updateUser->close();

    if ($userUpdated) {
        // ✅ Save generated password in reset_requests table
        $updateRequest = $conn->prepare("UPDATE password_reset_requests SET generated_password = ?, status = 'Completed' WHERE id = ?");
        $updateRequest->bind_param("si", $newPassword, $id);

        if ($updateRequest->execute()) {
            // ✅ Send password reset email automatically
            try {
                $emailResult = sendPasswordResetEmail($email, $recipientName, $username, $newPassword);
                
                if ($emailResult['success']) {
                    echo json_encode([
                        'status' => 'success', 
                        'password' => $newPassword,
                        'email_sent' => true,
                        'message' => 'Password generated and email sent successfully'
                    ]);
                } else {
                    // Password generated successfully, but email failed
                    // Still return success for password generation, but include email error info
                    echo json_encode([
                        'status' => 'success', 
                        'password' => $newPassword,
                        'email_sent' => false,
                        'email_error' => $emailResult['message'],
                        'message' => 'Password generated successfully, but email could not be sent: ' . $emailResult['message']
                    ]);
                }
            } catch (\Exception $e) {
                // Catch any errors during email sending
                echo json_encode([
                    'status' => 'success', 
                    'password' => $newPassword,
                    'email_sent' => false,
                    'email_error' => 'Email error: ' . $e->getMessage(),
                    'message' => 'Password generated successfully, but email failed: ' . $e->getMessage()
                ]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update reset request']);
        }
        $updateRequest->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update user password']);
    }
}

$conn->close();
