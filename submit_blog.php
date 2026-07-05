<?php
session_start();
require_once __DIR__ . '/config.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: landing.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $thoughts = $_POST['thoughts'];
    $username = $_SESSION['username'];

    // Database connection using config.php constants
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO community_blog_tbl (content, username) VALUES (?, ?)");
    $stmt->bind_param("ss", $thoughts, $username);

    if ($stmt->execute()) {
        echo "Blog post successfully submitted.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
