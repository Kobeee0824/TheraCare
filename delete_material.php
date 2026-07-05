<?php
session_start();
require_once __DIR__ . '/config.php';

// Restrict to staff (consultants)
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: landing.php");
    exit();
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $current_username = $_SESSION['username'];

    // First, check if the material exists and get the uploader info
    $check_stmt = $conn->prepare("SELECT file_path, thumbnail, uploader_name FROM learning_materials WHERE id=?");
    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        header("Location: learningmaterialsgc.php?status=delete_error&message=Material not found");
        exit();
    }
    
    $material = $check_result->fetch_assoc();
    $uploader_name = $material['uploader_name'];
    
    // Get current user's full name for comparison
    $user_stmt = $conn->prepare("SELECT first_name, last_name FROM users WHERE username = ?");
    $user_stmt->bind_param("s", $current_username);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    
    if ($user_result->num_rows === 0) {
        header("Location: learningmaterialsgc.php?status=delete_error&message=User not found");
        exit();
    }
    
    $user_data = $user_result->fetch_assoc();
    $current_user_fullname = trim($user_data['first_name'] . ' ' . $user_data['last_name']);
    
    // Check if current user is the uploader
    if ($current_user_fullname !== $uploader_name) {
        header("Location: learningmaterialsgc.php?status=delete_error&message=You can only delete your own materials");
        exit();
    }

    // If user is authorized, proceed with deletion
    // Delete physical files
    if (!empty($material['file_path']) && file_exists($material['file_path'])) {
        @unlink($material['file_path']);
    }
    if (!empty($material['thumbnail']) && file_exists($material['thumbnail'])) {
        @unlink($material['thumbnail']);
    }

    // Delete DB record
    $delete_stmt = $conn->prepare("DELETE FROM learning_materials WHERE id=?");
    $delete_stmt->bind_param("i", $id);
    if ($delete_stmt->execute()) {
        header("Location: learningmaterialsgc.php?status=deleted");
        exit();
    } else {
        header("Location: learningmaterialsgc.php?status=delete_error&message=Database error");
        exit();
    }
}
?>
