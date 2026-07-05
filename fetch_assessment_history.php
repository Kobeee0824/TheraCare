<?php
session_start();
require_once __DIR__ . '/config.php';

function get_top_categories($category_scores) {
    // Sort categories by score in descending order
    arsort($category_scores);
    // Return top 3 categories with scores > 0
    return array_slice(array_filter($category_scores, function($score) { return $score > 0; }), 0, 3, true);
}

// Check if the consultant is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Database connection
$servername = DB_HOST;
$dbusername = DB_USERNAME;
$dbpassword = DB_PASSWORD;
$dbname = DB_NAME;

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// Get the student username from the request
$student_username = isset($_GET['username']) ? $_GET['username'] : '';

if (empty($student_username)) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Username parameter is required']);
    exit();
}

// Get user_id from username
$user_id = null;
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $student_username);
$stmt->execute();
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

if (!$user_id) {
    echo json_encode(['error' => 'Student not found']);
    exit();
}

// Get all assessments for this user, ordered by most recent first
$stmt = $conn->prepare("SELECT id, assessment_date, concerns_selected, primary_concerns, well_rounded, summary FROM mooney_assessments WHERE user_id = ? ORDER BY assessment_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$assessments = [];
while ($row = $result->fetch_assoc()) {
    // Ensure assessment_date is in Asia/Manila for display
    if (!empty($row['assessment_date'])) {
        try {
            $dt = new DateTime($row['assessment_date'], new DateTimeZone('UTC'));
            $dt->setTimezone(new DateTimeZone('Asia/Manila'));
            $row['assessment_date'] = $dt->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            // keep original if parse fails
        }
    }
    $concerns = json_decode($row['concerns_selected'], true);
    $primary_concerns = json_decode($row['primary_concerns'], true);
    
    // Calculate category scores for this assessment using correct Mooney Assessment categories
    $categories = array(
        'Health' => array(1, 9, 17, 21, 25, 33, 41, 49, 57, 64, 70, 78, 86, 94, 103, 111, 119, 127, 134, 138, 146, 154, 174, 182, 190),
        'Financial' => array(2, 10, 18, 26, 34, 42, 50, 58, 65, 71, 79, 87, 95, 101, 104, 112, 120, 128, 139, 147, 155, 175, 183, 191),
        'Social' => array(4, 12, 20, 28, 36, 44, 52, 59, 66, 72, 80, 88, 96, 102, 105, 113, 121, 129, 140, 149, 157, 163, 169, 177, 184, 192, 199),
        'Emotional' => array(5, 13, 29, 37, 45, 53, 60, 67, 73, 81, 89, 97, 106, 114, 122, 130, 141, 150, 158, 164, 170, 178, 185, 193, 200),
        'Academic' => array(6, 14, 22, 30, 38, 46, 54, 61, 68, 75, 82, 91, 98, 108, 116, 124, 131, 136, 143, 151, 159, 165, 171, 179, 187, 195),
        'Career' => array(7, 15, 23, 31, 39, 47, 55, 62, 69, 76, 84, 92, 100, 109, 117, 125, 132, 137, 144, 152, 160, 166, 172, 180, 188, 197),
        'Institutional' => array(8, 16, 24, 32, 40, 56, 63, 77, 85, 93, 99, 110, 118, 126, 133, 145, 153, 161, 167, 173, 181, 189, 196)
    );
    
    $category_scores = array();
    foreach ($categories as $category_name => $item_numbers) {
        $category_scores[$category_name] = 0;
    }
    
    foreach ($concerns as $concern_id) {
        $concern_id = intval($concern_id);
        foreach ($categories as $category_name => $item_numbers) {
            if (in_array($concern_id, $item_numbers)) {
                $category_scores[$category_name]++;
                break;
            }
        }
    }
    
    $assessments[] = [
    'id' => $row['id'],
    'user_id' => $user_id,
        'assessment_date' => $row['assessment_date'],
        'total_concerns' => count($concerns),
        'primary_concerns' => count($primary_concerns),
        'well_rounded' => $row['well_rounded'],
        'summary' => $row['summary'],
        'category_scores' => $category_scores,
        'top_categories' => get_top_categories($category_scores)
    ];
}

$stmt->close();
$conn->close();

echo json_encode(['assessments' => $assessments]);
?>
