<?php
session_start();
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to perform this action.']);
    exit();
}

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'Booking ID is required.']);
    exit();
}

$bookingId = $data['id'];
$username = $_SESSION['username'];

// Log the session data for debugging
error_log("Cancel request received. Session username: $username, Booking ID: $bookingId");

// Database connection
$servername = DB_HOST;
$db_username = DB_USERNAME;
$password = DB_PASSWORD;
$dbname = DB_NAME;

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $db_username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if the booking exists and belongs to the user
    $stmt = $pdo->prepare("SELECT * FROM appointments_tbl WHERE id = ? AND username = ?");
    $stmt->execute([$bookingId, $username]);
    $booking = $stmt->fetch();

    // Log booking data
    error_log("Booking found: " . var_export($booking, true));

    if (!$booking) {
        echo json_encode(['success' => false, 'message' => 'Booking not found or unauthorized access.']);
        exit();
    }


    // Allow only 'pending' bookings to be cancelled (case-insensitive)
    if (strcasecmp($booking['status'], 'pending') === 0) {
        // Update status to 'Cancelled' and refresh dateUpdated if column exists
        $stmtUpdate = $pdo->prepare("UPDATE appointments_tbl SET status = 'Cancelled', dateUpdated = NOW() WHERE id = ?");
        $stmtUpdate->execute([$bookingId]);

        if ($stmtUpdate->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Booking cancelled.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to cancel booking.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Only pending bookings can be cancelled.']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
