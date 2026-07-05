<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/config.php';

// Set timezone to Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// Set MySQL session timezone to match PHP timezone (Asia/Manila = +08:00)
$conn->query("SET time_zone = '+08:00'");

$students = [];
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$gradeLevel = isset($_GET['grade_level']) ? trim($_GET['grade_level']) : '';
$section = isset($_GET['section']) ? trim($_GET['section']) : '';

// Build WHERE conditions
$whereConditions = ["user_type = 'student'"];
$params = [];
$paramTypes = '';

if ($q !== '') {
    $whereConditions[] = "(username LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR CONCAT(first_name,' ',last_name) LIKE ? OR email LIKE ?)";
    $like = "%$q%";
    $params = array_merge($params, [$like, $like, $like, $like, $like]);
    $paramTypes .= 'sssss';
}

if ($gradeLevel !== '') {
    $whereConditions[] = "grade_level = ?";
    $params[] = $gradeLevel;
    $paramTypes .= 's';
}

if ($section !== '') {
    $whereConditions[] = "section = ?";
    $params[] = $section;
    $paramTypes .= 's';
}

$whereClause = implode(' AND ', $whereConditions);

// Fetch ALL students (no pagination)
$fetchSql = "SELECT id, username, first_name, last_name, email, grade_level, section 
    FROM users 
    WHERE $whereClause
    ORDER BY last_name ASC, first_name ASC";
$stmt = $conn->prepare($fetchSql);
if (!empty($params)) {
    $stmt->bind_param($paramTypes, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $students[] = $row;
}
$stmt->close();
$conn->close();

header('Content-Type: application/json');
echo json_encode(['students' => $students]);

