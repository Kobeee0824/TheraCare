<?php
session_start();
require_once __DIR__ . '/config.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Content-Type: application/json');
    echo json_encode([]);
    exit();
}

// Database connection
$servername = DB_HOST;
$username_db = DB_USERNAME;
$password_db = DB_PASSWORD;
$dbname = DB_NAME;

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode([]);
    exit();
}

// Get username from session
$username = $_SESSION['username'] ?? '';

$bookedDates = [];

if ($username) {
    // Query appointments for this user
    $query = "SELECT appointment_date FROM appointments WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        // Format date as "Month Day, Year" (e.g., April 28, 2025)
        $dateFormatted = date('F j, Y', strtotime($row['appointment_date']));
        $bookedDates[] = $dateFormatted;
    }

    $stmt->close();
}

$conn->close();

// Return the booked dates as JSON
header('Content-Type: application/json');
echo json_encode($bookedDates);
?>
