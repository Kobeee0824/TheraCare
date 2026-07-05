<?php
session_start();
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to make a booking']);
    exit();
}

$username = $_SESSION['username'];
$data = json_decode(file_get_contents('php://input'), true);

// ✅ Validate all required data
if (!isset($data['date_of_booking']) || !isset($data['time_slot']) || !isset($data['reason'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid booking data']);
    exit();
}

$reason = trim($data['reason']);
if ($reason === '') {
    echo json_encode(['success' => false, 'message' => 'Please select a reason for consultation.']);
    exit();
}

// Format date
$date_of_booking = new DateTime($data['date_of_booking'], new DateTimeZone('UTC'));
$date_of_booking->setTimezone(new DateTimeZone('Asia/Manila'));
$date_of_booking = $date_of_booking->format('Y-m-d');

$time_slot = $data['time_slot'];

// Database setup
$servername = DB_HOST;
$dbusername = DB_USERNAME;
$password = DB_PASSWORD;
$dbname = DB_NAME;

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get user info
    $stmtUserDetails = $pdo->prepare("SELECT first_name, last_name, grade_level FROM users WHERE username = ?");
    $stmtUserDetails->execute([$username]);
    $userDetails = $stmtUserDetails->fetch();

    if (!$userDetails) {
        echo json_encode(['success' => false, 'message' => 'User details not found.']);
        exit();
    }

    // Check duplicate user booking
    $stmtUserCheck = $pdo->prepare("SELECT * FROM appointments_tbl WHERE username = ? AND datepicked = ? AND status IN ('Pending', 'Accepted')");
    $stmtUserCheck->execute([$username, $date_of_booking]);
    if ($stmtUserCheck->fetch()) {
        echo json_encode(['success' => false, 'message' => 'You already have a booking on this date.']);
        exit();
    }

    // Check if time slot is taken
    $stmtCheck = $pdo->prepare("SELECT * FROM appointments_tbl WHERE datepicked = ? AND timeslot = ? AND status IN ('Pending', 'Accepted')");
    $stmtCheck->execute([$date_of_booking, $time_slot]);
    if ($stmtCheck->fetch()) {
        echo json_encode(['success' => false, 'message' => 'This time slot is already taken. Please choose another one.']);
        exit();
    }

    // ✅ Insert into database including the reason
    $stmt = $pdo->prepare("INSERT INTO appointments_tbl (username, first_name, last_name, grade_level, datepicked, timeslot, reason, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $status = 'Pending';
    $stmt->execute([
        $username,
        $userDetails['first_name'],
        $userDetails['last_name'],
        $userDetails['grade_level'],
        $date_of_booking,
        $time_slot,
        $reason,
        $status
    ]);

    

    echo json_encode([
        'success' => true,
        'message' => 'Your booking was successful!',
        'newBooking' => [
            'dateCreated' => date('Y-m-d H:i:s'),
            'status' => 'Pending',
            'datepicked' => $date_of_booking,
            'timeslot' => $time_slot,
            'reason' => $reason
        ]
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
