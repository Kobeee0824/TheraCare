<?php
session_start();
require_once __DIR__ . '/config.php';

// Database connection
$servername = DB_HOST;
$username = DB_USERNAME;
$password = DB_PASSWORD;
$dbname = DB_NAME;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure only consultants can access this page based on username
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: landing.php');
    exit();
}

// Get the logged-in user's username
$loggedInUsername = $_SESSION['username'];

// Check if the user is a consultant
$stmt = $conn->prepare("SELECT * FROM consultant_tbl WHERE Username = ?");
$stmt->bind_param("s", $loggedInUsername);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // User is not a consultant
    header('Location: landing.php');
    exit();
}

// Get the request ID and new status
$request_id = $_POST['request_id'];
$status = $_POST['status'];

// Check the current status of the appointment
$sql = "SELECT status FROM appointments_tbl WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $request_id);
$stmt->execute();
$result = $stmt->get_result();
$request = $result->fetch_assoc();

// If the status is already "accepted" or "rejected", prevent further updates
if ($request['status'] == 'accepted' || $request['status'] == 'rejected') {
    // Redirect back with an error message
    header("Location: central_request_table.php?error=Status already updated");
    exit();
}

// Update the status of the request in the database
$sql = "UPDATE appointments_tbl SET status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $request_id);

if ($stmt->execute()) {
    // Status updated successfully, redirect to the request table
    header('Location: central_request_table.php');
    exit();
} else {
    // Error in updating status
    echo "Error updating status: " . $conn->error;
}

$conn->close();
?>
