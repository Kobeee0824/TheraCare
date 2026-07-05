<?php
/**
 * API endpoint to get count of unread appointment notifications for a student
 * 
 * Unread notifications are when:
 * 1. Status has changed (dateUpdated > student_last_viewed_at)
 * 2. Diagnosis notes were added (diagnosis_notes is not null AND was added after last view)
 * 3. Student hasn't viewed the appointment yet (student_last_viewed_at is NULL)
 * 
 * Returns JSON with count of unread appointments
 */
session_start();
require_once __DIR__ . '/config.php';

// Only allow logged-in students
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['count' => 0]);
    exit;
}

$username = $_SESSION['username'];

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    echo json_encode(['count' => 0, 'error' => 'Database connection failed']);
    exit;
}

// Count unread appointments for this student
// An appointment is "unread" if:
// 1. student_last_viewed_at is NULL (never viewed), OR
// 2. dateUpdated > student_last_viewed_at (status/diagnosis changed after last view), OR
// 3. diagnosis_notes was added after last view (diagnosis_notes IS NOT NULL AND (student_last_viewed_at IS NULL OR diagnosis_by timestamp > student_last_viewed_at))
$stmt = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM appointments_tbl 
    WHERE username = ? 
    AND (
        student_last_viewed_at IS NULL 
        OR dateUpdated > student_last_viewed_at
        OR (diagnosis_notes IS NOT NULL AND (student_last_viewed_at IS NULL OR dateUpdated > student_last_viewed_at))
    )
");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$count = (int)$row['count'];

$stmt->close();
$conn->close();

header('Content-Type: application/json');
echo json_encode(['count' => $count]);

