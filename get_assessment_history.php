<?php
// get_assessment_history.php
session_start();
require_once __DIR__ . '/config.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || !isset($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode([]);
    exit();
}

// Database connection
$servername = DB_HOST;
$db_username = DB_USERNAME;
$db_password = DB_PASSWORD;
$dbname = DB_NAME;

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode([]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Get assessment history
$stmt = $conn->prepare("SELECT id, assessment_date, concerns_selected, primary_concerns, well_rounded, summary FROM mooney_assessments WHERE user_id = ? ORDER BY assessment_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$history = array();
while ($row = $result->fetch_assoc()) {
    // Ensure assessment_date is in Asia/Manila for display
    if (!empty($row['assessment_date'])) {
        try {
            $dt = new DateTime($row['assessment_date'], new DateTimeZone('UTC'));
            $dt->setTimezone(new DateTimeZone('Asia/Manila'));
            $row['assessment_date'] = $dt->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            // If parsing fails, keep original
        }
    }
    // Count the number of concerns
    $concerns = json_decode($row['concerns_selected'], true);
    $primary_concerns = json_decode($row['primary_concerns'], true);
    
    $row['total_concerns'] = is_array($concerns) ? count($concerns) : 0;
    $row['primary_concerns'] = is_array($primary_concerns) ? count($primary_concerns) : 0;
    
    $history[] = $row;
}

$stmt->close();
$conn->close();

header('Content-Type: application/json');
echo json_encode($history);
?>