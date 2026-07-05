<?php
session_start();

// Include configuration
require_once 'config.php';
require_once __DIR__ . '/vendor/autoload.php';

use TheraCare\Utils;

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];

function showAlert($icon, $title, $text, $redirect = null) {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Updating Password</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: '$icon',
                title: '$title',
                text: '$text',
                allowOutsideClick: false,
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    " . ($redirect ? "window.location.href = '$redirect';" : "window.history.back();") . "
                }
            });
        </script>
    </body>
    </html>";
    exit();
}

// Check if form fields are set
if (!isset($_POST['current_password'], $_POST['new_password'], $_POST['confirm_password'])) {
    showAlert('error', 'Missing Fields', 'Please fill out all fields.');
}

$current_password = $_POST['current_password'];
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

// Check if new passwords match
if ($new_password !== $confirm_password) {
    showAlert('warning', 'Password Mismatch', 'New password and confirm password do not match.');
}

// Enforce strong password requirements
if (!Utils::isStrongPassword($new_password)) {
    showAlert(
        'warning',
        'Weak Password',
        'Password must be at least 8 characters and include uppercase, lowercase, and a digit.'
    );
}

// DB connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    showAlert('error', 'Database Error', 'Failed to connect to database.');
}

// Get current hashed password
$stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($hashed_password);
$stmt->fetch();
$stmt->close();

// Check if current password is correct
if (!password_verify($current_password, $hashed_password)) {
    $conn->close();
    showAlert('error', 'Incorrect Password', 'Your current password is incorrect.');
}

// Hash new password and update
$new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$update_stmt = $conn->prepare("UPDATE users SET password = ?, is_default_password = 0 WHERE username = ?");
$update_stmt->bind_param("ss", $new_hashed_password, $username);

if ($update_stmt->execute()) {
    $update_stmt->close();
    
    // Clear default password flag in the current session to avoid re-prompt
    $_SESSION['is_default_password'] = 0;
    
    // Get user type to determine redirect page
    $user_type_stmt = $conn->prepare("SELECT user_type FROM users WHERE username = ?");
    $user_type_stmt->bind_param("s", $username);
    $user_type_stmt->execute();
    $user_type_stmt->bind_result($user_type);
    $user_type_stmt->fetch();
    $user_type_stmt->close();
    $conn->close();
    
    // Determine redirect page based on user type
    $redirect_page = 'profile.php'; // default for students
    if ($user_type === 'consultant') {
        $redirect_page = 'consultant.php';
    } elseif ($user_type === 'admin') {
        $redirect_page = 'admin_dashboard.php';
    }
    
    showAlert('success', 'Success', 'Password updated successfully!', $redirect_page);
} else {
    $update_stmt->close();
    $conn->close();
    showAlert('error', 'Update Failed', 'Something went wrong. Please try again.');
}
?>
