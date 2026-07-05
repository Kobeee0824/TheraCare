<?php
session_start();
require_once __DIR__ . '/config.php';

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

// Get user_id from username (using 'id' column, not 'user_id')
$user_id = null;
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $student_username);
$stmt->execute();
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

if (!$user_id) {
    echo json_encode(['error' => 'Student not found', 'debug' => 'Username: ' . $student_username]);
    exit();
}

// Debug: Check if there are any assessments for this user
$debug_stmt = $conn->prepare("SELECT COUNT(*) as count FROM mooney_assessments WHERE user_id = ?");
$debug_stmt->bind_param("i", $user_id);
$debug_stmt->execute();
$debug_result = $debug_stmt->get_result();
$debug_row = $debug_result->fetch_assoc();
$debug_stmt->close();

// Get the latest assessment for this user
$stmt = $conn->prepare("SELECT concerns_selected, primary_concerns, well_rounded, summary FROM mooney_assessments WHERE user_id = ? ORDER BY assessment_date DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['error' => 'No assessment found', 'debug' => 'User ID: ' . $user_id . ', Total assessments: ' . $debug_row['count']]);
    exit();
}

$assessment = $result->fetch_assoc();
$stmt->close();

// Parse the concerns data
$concerns = json_decode($assessment['concerns_selected'], true);
$primary_concerns = json_decode($assessment['primary_concerns'], true);
$well_rounded = $assessment['well_rounded'];

// Calculate category scores
$category_scores = [
    'Academic' => 0,
    'Career' => 0,
    'Financial' => 0,
    'Personal' => 0,
    'Social' => 0,
    'Health' => 0
];

// Since concerns_selected contains IDs, we need to map them to categories
// This is a simplified mapping - you may need to adjust based on your actual concern IDs
foreach ($concerns as $concern_id) {
    // Map concern IDs to categories (you'll need to adjust this based on your actual data)
    if (in_array($concern_id, ['1', '2', '3', '4', '5'])) {
        $category_scores['Academic']++;
    } elseif (in_array($concern_id, ['6', '7', '8', '9', '10'])) {
        $category_scores['Career']++;
    } elseif (in_array($concern_id, ['11', '12', '13', '14', '15'])) {
        $category_scores['Financial']++;
    } elseif (in_array($concern_id, ['16', '17', '18', '19', '20'])) {
        $category_scores['Personal']++;
    } elseif (in_array($concern_id, ['21', '22', '23', '24', '25'])) {
        $category_scores['Social']++;
    } elseif (in_array($concern_id, ['26', '27', '28', '29', '30'])) {
        $category_scores['Health']++;
    }
}

// Get top 3 categories
arsort($category_scores);
$top_categories = array_slice($category_scores, 0, 3, true);

// Generate recommendations based on the assessment
$recommendations = generateRecommendations($category_scores, $primary_concerns, $well_rounded);

// Prepare response
$response = [
    'total_concerns' => count($concerns),
    'primary_concerns' => count($primary_concerns),
    'category_scores' => $category_scores,
    'top_categories' => $top_categories,
    'recommendations' => $recommendations,
    'summary' => $assessment['summary']
];

echo json_encode($response);

$conn->close();

// Function to generate recommendations based on assessment results
function generateRecommendations($category_scores, $primary_concerns, $well_rounded) {
    $recommendations = [];
    
    // Academic recommendations
    if ($category_scores['Academic'] > 0) {
        $recommendations[] = "Consider scheduling regular study sessions and utilizing campus academic resources.";
    }
    
    // Career recommendations
    if ($category_scores['Career'] > 0) {
        $recommendations[] = "Explore career counseling services and internship opportunities to gain practical experience.";
    }
    
    // Financial recommendations
    if ($category_scores['Financial'] > 0) {
        $recommendations[] = "Look into financial aid options and budgeting workshops to better manage expenses.";
    }
    
    // Personal recommendations
    if ($category_scores['Personal'] > 0) {
        $recommendations[] = "Practice mindfulness techniques and consider joining support groups for personal development.";
    }
    
    // Social recommendations
    if ($category_scores['Social'] > 0) {
        $recommendations[] = "Participate in campus activities and clubs to build social connections and reduce isolation.";
    }
    
    // Health recommendations
    if ($category_scores['Health'] > 0) {
        $recommendations[] = "Establish a regular sleep schedule and physical activity routine to improve overall wellbeing.";
    }
    
    // If well-rounded is no, add general recommendation
    if ($well_rounded === 'no') {
        $recommendations[] = "Focus on developing a more balanced approach to address concerns across different life areas.";
    }
    
    return $recommendations;
}
?>