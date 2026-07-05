<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/send_email.php';

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$consultantUsername = $_SESSION['username'] ?? '';

$input = json_decode(file_get_contents('php://input'), true);
$studentUsername = isset($input['student_username']) ? trim($input['student_username']) : '';
$customMessage = isset($input['message']) ? trim($input['message']) : '';

if ($studentUsername === '' || $studentUsername === $consultantUsername) {
    echo json_encode(['success' => false, 'message' => 'Invalid student selected.']);
    exit;
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

// Fetch consultant details for personalized message
$consultantStmt = $conn->prepare("SELECT first_name, last_name FROM users WHERE username = ? LIMIT 1");
$consultantStmt->bind_param('s', $consultantUsername);
$consultantStmt->execute();
$consultantResult = $consultantStmt->get_result();
$consultant = $consultantResult->fetch_assoc();
$consultantStmt->close();

if (!$consultant) {
    $conn->close();
    echo json_encode(['success' => false, 'message' => 'Unable to verify consultant details.']);
    exit;
}

$consultantName = trim(($consultant['first_name'] ?? '') . ' ' . ($consultant['last_name'] ?? ''));
if ($consultantName === '') {
    $consultantName = 'one of your counselors';
}

// Fetch student details (name and email)
$studentStmt = $conn->prepare("SELECT first_name, last_name, email FROM users WHERE username = ? LIMIT 1");
$studentStmt->bind_param('s', $studentUsername);
$studentStmt->execute();
$studentResult = $studentStmt->get_result();
$student = $studentResult->fetch_assoc();
$studentStmt->close();

if (!$student) {
    $conn->close();
    echo json_encode(['success' => false, 'message' => 'Student not found.']);
    exit;
}

$studentEmail = $student['email'] ?? '';
$studentName = trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''));

if (empty($studentEmail)) {
    $conn->close();
    echo json_encode(['success' => false, 'message' => 'Student email not found. Please ensure the student has an email address in their profile.']);
    exit;
}

// Send email notification
$emailResult = sendAppointmentRequestEmail($studentEmail, $studentName, $consultantName, $customMessage);
$conn->close();

if ($emailResult['success']) {
    echo json_encode([
        'success' => true,
        'message' => 'Appointment request email has been sent to the student successfully.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to send email: ' . $emailResult['message']
    ]);
}


