<?php
// get_student_intervention_data.php
session_start();
require_once __DIR__ . '/config.php';

// Debug session information
error_log("Intervention API Session Debug:");
error_log("Session ID: " . session_id());
error_log("Session data: " . json_encode($_SESSION));
error_log("Cookies: " . json_encode($_COOKIE));
error_log("Request headers: " . json_encode(getallheaders()));

// Check if the user is logged in and has consultant/admin access
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || (!isset($_SESSION['user_id']) && !isset($_SESSION['username']))) {
    header('HTTP/1.1 401 Unauthorized');
    header('Content-Type: application/json');
    echo json_encode([
        'error' => 'Unauthorized - Please log in',
        'debug' => [
            'session_id' => session_id(),
            'logged_in' => $_SESSION['logged_in'] ?? 'not set',
            'user_id' => $_SESSION['user_id'] ?? 'not set',
            'username' => $_SESSION['username'] ?? 'not set'
        ]
    ]);
    exit();
}

// Check if user is consultant, admin, or staff
if (!isset($_SESSION['user_type']) || !in_array($_SESSION['user_type'], ['consultant', 'admin', 'staff'])) {
    header('HTTP/1.1 403 Forbidden');
    header('Content-Type: application/json');
    echo json_encode([
        'error' => 'Access denied - Consultant/Admin/Staff access required',
        'debug' => [
            'user_type' => $_SESSION['user_type'] ?? 'not set'
        ]
    ]);
    exit();
}

// Database connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// Set timezone
date_default_timezone_set('Asia/Manila');
$conn->query("SET time_zone = '+08:00'");

// Define concern categories (same as in self_assessment.php)
$categories = [
    'Health' => [1, 9, 17, 21, 25, 33, 41, 49, 57, 64, 70, 78, 86, 94, 103, 111, 119, 127, 134, 138, 146, 154, 174, 182, 190],
    'Financial' => [2, 10, 18, 26, 34, 42, 50, 58, 65, 71, 79, 87, 95, 101, 104, 112, 120, 128, 139, 147, 155, 175, 183, 191],
    'Social' => [4, 12, 20, 28, 36, 44, 52, 59, 66, 72, 80, 88, 96, 102, 105, 113, 121, 129, 140, 149, 157, 163, 169, 177, 184, 192, 199],
    'Emotional' => [5, 13, 29, 37, 45, 53, 60, 67, 73, 81, 89, 97, 106, 114, 122, 130, 141, 150, 158, 164, 170, 178, 185, 193, 200],
    'Academic' => [6, 14, 22, 30, 38, 46, 54, 61, 68, 75, 82, 91, 98, 108, 116, 124, 131, 136, 143, 151, 159, 165, 171, 179, 187, 195],
    'Career' => [7, 15, 23, 31, 39, 47, 55, 62, 69, 76, 84, 92, 100, 109, 117, 125, 132, 137, 144, 152, 160, 166, 172, 180, 188, 197],
    'Institutional' => [8, 16, 24, 32, 40, 56, 63, 77, 85, 93, 99, 110, 118, 126, 133, 145, 153, 161, 167, 173, 181, 189, 196]
];

/**
 * Calculate attention score for a student based on their assessment history
 */
function calculateInterventionScore($assessments, $categories) {
    if (empty($assessments)) {
        return [
            'intervention_score' => 0,
            'intervention_level' => 'none',
            'total_concerns' => 0,
            'primary_concerns' => 0,
            'concern_categories' => 0,
            'category_breakdown' => [],
            'recent_assessment_days' => null,
            'urgency_message' => 'No assessment data available',
            'needs_attention' => false
        ];
    }

    $totalConcerns = 0;
    $totalPrimaryConcerns = 0;
    $categoryCounts = [];
    $recentAssessment = null;
    $maxDaysSinceAssessment = 0;

    // Initialize category counts
    foreach ($categories as $category => $items) {
        $categoryCounts[$category] = 0;
    }

    // Process each assessment
    foreach ($assessments as $assessment) {
        $concerns = json_decode($assessment['concerns_selected'], true);
        $primaryConcerns = json_decode($assessment['primary_concerns'], true);
        
        if (is_array($concerns)) {
            $totalConcerns += count($concerns);
        }
        if (is_array($primaryConcerns)) {
            $totalPrimaryConcerns += count($primaryConcerns);
        }

        // Count concerns by category
        if (is_array($concerns)) {
            foreach ($concerns as $concernId) {
                foreach ($categories as $category => $items) {
                    if (in_array($concernId, $items)) {
                        $categoryCounts[$category]++;
                    }
                }
            }
        }

        // Track most recent assessment
        $assessmentDate = new DateTime($assessment['assessment_date']);
        $daysSince = (new DateTime())->diff($assessmentDate)->days;
        if ($recentAssessment === null || $daysSince < $maxDaysSinceAssessment) {
            $recentAssessment = $assessment;
            $maxDaysSinceAssessment = $daysSince;
        }
    }

    // Calculate metrics
    $activeCategories = array_filter($categoryCounts, function($count) { return $count > 0; });
    $concernCategories = count($activeCategories);
    $avgConcernsPerAssessment = count($assessments) > 0 ? $totalConcerns / count($assessments) : 0;
    $avgPrimaryConcernsPerAssessment = count($assessments) > 0 ? $totalPrimaryConcerns / count($assessments) : 0;

    // SIMPLIFIED: Use total concerns count as the score
    // Score is simply the total number of concerns selected across all assessments
    $interventionScore = $totalConcerns;

    // Determine intervention level based on total concerns count
    $interventionLevel = 'none';
    $urgencyMessage = 'No assessment data available';
    $needsAttention = false;
    
    if ($totalConcerns >= 26) {
        $interventionLevel = 'high'; // Elevated
        $urgencyMessage = '⚠️ NEEDS ADDITIONAL SUPPORT - High number of concerns requiring support';
        $needsAttention = true;
    } elseif ($totalConcerns >= 15) {
        $interventionLevel = 'moderate';
        $urgencyMessage = '💭 MODERATE CONCERNS - May benefit from a check-in or additional support';
        $needsAttention = true;
    } elseif ($totalConcerns >= 6) {
        $interventionLevel = 'low'; // Mild
        $urgencyMessage = '✅ MANAGING WELL - Few concerns, appears to be handling things well';
    } elseif ($totalConcerns >= 1) {
        $interventionLevel = 'minimal'; // Stable
        $urgencyMessage = '🌟 DOING GREAT - Very few concerns, appears to be thriving';
    } else {
        $interventionLevel = 'none';
        $urgencyMessage = 'No concerns reported';
    }

    return [
        'intervention_score' => round($interventionScore),
        'intervention_level' => $interventionLevel,
        'total_concerns' => $totalConcerns,
        'primary_concerns' => $totalPrimaryConcerns,
        'concern_categories' => $concernCategories,
        'recent_assessment_days' => $maxDaysSinceAssessment,
        'urgency_message' => $urgencyMessage,
        'category_breakdown' => $activeCategories,
        'needs_attention' => $needsAttention,
        'avg_concerns_per_assessment' => round($avgConcernsPerAssessment, 1),
        'avg_primary_concerns_per_assessment' => round($avgPrimaryConcernsPerAssessment, 1)
    ];
}

// Get all students with their assessment data
$query = "
    SELECT 
        u.id, u.username, u.first_name, u.last_name, u.email, u.grade_level, u.section,
        ma.id as assessment_id, ma.assessment_date, ma.concerns_selected, ma.primary_concerns, 
        ma.well_rounded, ma.summary
    FROM users u
    LEFT JOIN mooney_assessments ma ON u.id = ma.user_id
    WHERE u.user_type = 'student'
    ORDER BY u.last_name, u.first_name, ma.assessment_date DESC
";

$result = $conn->query($query);
if (!$result) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Database query failed: ' . $conn->error]);
    exit();
}

// Group assessments by student
$students = [];
while ($row = $result->fetch_assoc()) {
    $studentId = $row['id'];
    
    if (!isset($students[$studentId])) {
        $students[$studentId] = [
            'id' => $row['id'],
            'username' => $row['username'],
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'email' => $row['email'],
            'grade_level' => $row['grade_level'],
            'section' => $row['section'],
            'assessments' => []
        ];
    }
    
    // Add assessment if it exists
    if ($row['assessment_id']) {
        $students[$studentId]['assessments'][] = [
            'id' => $row['assessment_id'],
            'assessment_date' => $row['assessment_date'],
            'concerns_selected' => $row['concerns_selected'],
            'primary_concerns' => $row['primary_concerns'],
            'well_rounded' => $row['well_rounded'],
            'summary' => $row['summary']
        ];
    }
}

// Calculate intervention scores for each student
$studentsWithIntervention = [];
foreach ($students as $student) {
    $interventionData = calculateInterventionScore($student['assessments'], $categories);
    $student['intervention_data'] = $interventionData;
    $studentsWithIntervention[] = $student;
}

// Sort by intervention score (highest first - most suffering first)
usort($studentsWithIntervention, function($a, $b) {
    return $b['intervention_data']['intervention_score'] - $a['intervention_data']['intervention_score'];
});

// Calculate baseline statistics
$studentsWithData = array_filter($studentsWithIntervention, function($s) {
    return $s['intervention_data']['total_concerns'] > 0;
});

$baseline = null;
if (!empty($studentsWithData)) {
    $totalConcerns = array_map(function($s) { return $s['intervention_data']['total_concerns']; }, $studentsWithData);
    $concernCategories = array_map(function($s) { return $s['intervention_data']['concern_categories']; }, $studentsWithData);
    
    $baseline = [
        'total_students' => count($studentsWithData),
        'avg_concerns' => round(array_sum($totalConcerns) / count($totalConcerns), 2),
        'max_concerns' => max($totalConcerns),
        'min_concerns' => min($totalConcerns),
        'avg_categories' => round(array_sum($concernCategories) / count($concernCategories), 2),
        'max_categories' => max($concernCategories)
    ];
}

// Debug information
error_log("Intervention API Debug:");
error_log("Total students processed: " . count($studentsWithIntervention));
error_log("Students with data: " . count($studentsWithData));
error_log("Baseline: " . json_encode($baseline));

$conn->close();

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'students' => $studentsWithIntervention,
    'baseline' => $baseline,
    'total_students' => count($studentsWithIntervention),
    'categories' => array_keys($categories)
]);
?>
