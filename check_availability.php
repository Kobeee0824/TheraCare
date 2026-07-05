<?php
session_start();
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

// Set the default timezone to Asia/Manila (adjust as necessary for your server's timezone)
date_default_timezone_set('Asia/Manila'); 

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to check availability']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['date_of_booking'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit();
}

$date_of_booking = new DateTime($data['date_of_booking'], new DateTimeZone('UTC'));
$date_of_booking->setTimezone(new DateTimeZone('Asia/Manila'));
$date_of_booking = $date_of_booking->format('Y-m-d');  // Convert back to string for SQL query

// Database connection
$servername = DB_HOST; 
$dbusername = DB_USERNAME; 
$password = DB_PASSWORD; 
$dbname = DB_NAME; 

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch all booked time slots for the selected date
    $stmt = $pdo->prepare("SELECT timeslot FROM appointments_tbl WHERE datepicked = ? AND status IN ('Pending', 'Accepted')");

    $stmt->execute([$date_of_booking]);
    $bookedSlots = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode(['success' => true, 'booked_slots' => $bookedSlots]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
