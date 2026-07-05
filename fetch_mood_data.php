<?php
session_start();
require_once __DIR__ . '/config.php';

// Set timezone to Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');

header('Content-Type: application/json');

// Check if consultant is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode(['error' => 'Not authorized']);
    exit();
}

$username = $_GET['username'] ?? '';
$filter = $_GET['filter'] ?? 'week';
$date = $_GET['date'] ?? null;

// Database connection
$servername = DB_HOST;
$dbusername = DB_USERNAME;
$dbpassword = DB_PASSWORD;
$dbname = DB_NAME;

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// Set MySQL session timezone to match PHP timezone (Asia/Manila = +08:00)
$conn->query("SET time_zone = '+08:00'");

// Prepare response
$response = [
    'trend' => [],
    'distribution' => [],
    'entries' => []
];

// Date conditions and grouping
$date_condition = "";
$group_by = "";
$date_format = "";

// For specific date selection
if ($date) {
    $date_condition = "DATE(entry_date) = '$date'";
    $group_by = "HOUR(entry_date)";
    $date_format = "HOUR(entry_date) AS time_unit";
} else {
    // For predefined filters
    switch ($filter) {
        case 'today':
            $date_condition = "DATE(entry_date) = CURDATE()";
            $group_by = "HOUR(entry_date)";
            $date_format = "HOUR(entry_date) AS time_unit";
            break;
            
        case 'week':
            $date_condition = "entry_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            $group_by = "DATE(entry_date)";
            $date_format = "DATE(entry_date) AS time_unit";
            break;
            
        case 'month':
            $date_condition = "entry_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            $group_by = "DATE(entry_date)";
            $date_format = "DATE(entry_date) AS time_unit";
            break;
            
        case 'year':
            $date_condition = "entry_date >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)";
            $group_by = "YEAR(entry_date), MONTH(entry_date)";
            $date_format = "CONCAT(YEAR(entry_date), '-', LPAD(MONTH(entry_date), 2, '0'), '-01') AS time_unit";
            break;
    }
}

// Get trend data
$query = "SELECT $date_format, 
         AVG(mood_level) AS avg_mood,
         COUNT(*) AS entry_count
         FROM mood_entries 
         WHERE username = ?" . 
         ($date_condition ? " AND $date_condition" : "") . 
         " GROUP BY $group_by
         ORDER BY time_unit ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $response['trend'][] = $row;
}
$stmt->close();

// Get distribution data
$dist_query = "SELECT mood_level, 
              COUNT(*) AS count,
              ROUND(COUNT(*)/(SELECT COUNT(*) FROM mood_entries WHERE username = ?" . 
              ($date_condition ? " AND $date_condition" : "") . ")*100,1) AS percentage
              FROM mood_entries
              WHERE username = ?" . 
              ($date_condition ? " AND $date_condition" : "") . 
              " GROUP BY mood_level
              ORDER BY mood_level ASC";

$stmt = $conn->prepare($dist_query);
$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $response['distribution'][] = $row;
}
$stmt->close();

// Get all entries
$entries_query = "SELECT *, 
                 DATE_FORMAT(entry_date, '%Y-%m-%d %H:%i') AS formatted_date,
                 TIMESTAMPDIFF(HOUR, entry_date, NOW()) AS hours_ago
                 FROM mood_entries 
                 WHERE username = ?" . 
                 ($date_condition ? " AND $date_condition" : "") . 
                 " ORDER BY entry_date DESC";

$stmt = $conn->prepare($entries_query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $response['entries'][] = $row;
}
$stmt->close();

$conn->close();

echo json_encode($response);
?>