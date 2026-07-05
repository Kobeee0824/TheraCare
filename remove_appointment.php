<?php
session_start();
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to perform this action.']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'Booking ID is required.']);
    exit();
}

$bookingId = $data['id'];
$username = $_SESSION['username'];

// Database connection
$servername = DB_HOST;
$db_username = DB_USERNAME;
$password = DB_PASSWORD;
$dbname = DB_NAME;

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $db_username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if the booking exists and if the user is the owner
    $stmt = $pdo->prepare("SELECT * FROM appointments_tbl WHERE id = ? AND username = ?");
    $stmt->execute([$bookingId, $username]);
    $booking = $stmt->fetch();

    if (!$booking) {
        echo json_encode(['success' => false, 'message' => 'Booking not found or unauthorized access.']);
        exit();
    }

    // Only remove bookings with status 'Pending' or 'Rejected'
    if ($booking['status'] === 'Pending' || $booking['status'] === 'Rejected') {
        // Delete the booking
        $stmtDelete = $pdo->prepare("DELETE FROM appointments_tbl WHERE id = ?");
        $stmtDelete->execute([$bookingId]);

        echo json_encode(['success' => true, 'message' => 'Booking removed successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'You cannot remove this booking as it is not pending or rejected.']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
