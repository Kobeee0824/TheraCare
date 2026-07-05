<?php
// get_assessment_details.php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Check if assessment ID is provided
if (!isset($_GET['id'])) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Assessment ID is required']);
    exit();
}

$assessment_id = $_GET['id'];
// Accept user_id from GET if provided, else fallback to session
if (isset($_GET['user_id'])) {
    $user_id = intval($_GET['user_id']);
} else if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'User ID is required']);
    exit();
}

// Database connection
require_once __DIR__ . '/config.php';
$servername = DB_HOST;
$db_username = DB_USERNAME;
$db_password = DB_PASSWORD;
$dbname = DB_NAME;

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// Get assessment details
$stmt = $conn->prepare("SELECT assessment_date, concerns_selected, primary_concerns, well_rounded, summary FROM mooney_assessments WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $assessment_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('HTTP/1.1 404 Not Found');
    echo json_encode(['error' => 'Assessment not found']);
    exit();
}

$assessment = $result->fetch_assoc();
$stmt->close();

// Decode JSON data
$selected_concerns = json_decode($assessment['concerns_selected'], true);
$primary_concerns = json_decode($assessment['primary_concerns'], true);

// Define categories and their associated item numbers (same as in self_assessment.php)
$categories = array(
    'Health' => array(1, 9, 17, 21, 25, 33, 41, 49, 57, 64, 70, 78, 86, 94, 103, 111, 119, 127, 134, 138, 146, 154, 174, 182, 190),
    'Financial' => array(2, 10, 18, 26, 34, 42, 50, 58, 65, 71, 79, 87, 95, 101, 104, 112, 120, 128, 139, 147, 155, 175, 183, 191),
    'Social' => array(4, 12, 20, 28, 36, 44, 52, 59, 66, 72, 80, 88, 96, 102, 105, 113, 121, 129, 140, 149, 157, 163, 169, 177, 184, 192, 199),
    'Emotional' => array(5, 13, 29, 37, 45, 53, 60, 67, 73, 81, 89, 97, 106, 114, 122, 130, 141, 150, 158, 164, 170, 178, 185, 193, 200),
    'Academic' => array(6, 14, 22, 30, 38, 46, 54, 61, 68, 75, 82, 91, 98, 108, 116, 124, 131, 136, 143, 151, 159, 165, 171, 179, 187, 195),
    'Career' => array(7, 15, 23, 31, 39, 47, 55, 62, 69, 76, 84, 92, 100, 109, 117, 125, 132, 137, 144, 152, 160, 166, 172, 180, 188, 197),
    'Institutional' => array(8, 16, 24, 32, 40, 56, 63, 77, 85, 93, 99, 110, 118, 126, 133, 145, 153, 161, 167, 173, 181, 189, 196)
);

// Calculate scores for each category
$category_scores = array();
$primary_category_scores = array();

foreach ($categories as $category => $items) {
    $category_scores[$category] = 0;
    $primary_category_scores[$category] = 0;
    
    foreach ($items as $item) {
        if (is_array($selected_concerns) && in_array($item, $selected_concerns)) {
            $category_scores[$category]++;
        }
        if (is_array($primary_concerns) && in_array($item, $primary_concerns)) {
            $primary_category_scores[$category]++;
        }
    }
}

// Get top 3 categories
arsort($category_scores);
$top_categories = array_slice($category_scores, 0, 3, true);

// Generate recommendations based on categories
$recommendations = array();

foreach ($top_categories as $category => $score) {
    switch ($category) {
        case 'Health':
            $recommendations[] = "Consider scheduling a consultation with our health and wellness counselor to address your physical health concerns.";
            break;
        case 'Financial':
            $recommendations[] = "Our financial aid advisor can help you explore options for managing educational expenses and financial planning.";
            break;
        case 'Social':
            $recommendations[] = "Joining student organizations or social groups might help address feelings of isolation and improve your social connections.";
            break;
        case 'Emotional':
            $recommendations[] = "Speaking with a counselor could provide support for managing emotional challenges and developing coping strategies.";
            break;
        case 'Academic':
            $recommendations[] = "Our academic support center offers tutoring and study skills workshops to help improve your academic performance.";
            break;
        case 'Career':
            $recommendations[] = "Visit the career center for guidance on vocational choices, resume building, and job search strategies.";
            break;
        case 'Institutional':
            $recommendations[] = "Consider discussing your concerns about institutional policies with student affairs representatives.";
            break;
    }
}

// Prepare response
// Build selected items per category (numbers and texts) for drill-down
$assessment_items = array(
    1 => "Feeling tired much of the time", 2 => "Going into debt for college expenses", 3 => "Not enough time for recreation",
    4 => "Losing friends", 5 => "Taking things too seriously", 6 => "Forgetting things I've learned in school",
    7 => "Restless at delay in starting life work", 8 => "College too indifferent to student needs", 9 => "Being underweight",
    10 => "Graduation threatened by lack of funds", 11 => "Too little chance to get into sports", 12 => "Wanting to be more popular",
    13 => "Worrying about unimportant things", 14 => "Getting low grades", 15 => "Doubting wisdom of my vocational choice",
    16 => "Dull classes", 17 => "Being overweight", 18 => "Needing money for graduate training",
    19 => "Too little chance to enjoy art or music", 20 => "Being left out of things", 21 => "Nervousness",
    22 => "Weak in writing", 23 => "Purpose in going to college not clear", 24 => "Too many poor teachers",
    25 => "Not getting enough exercise", 26 => "Too many financial problems", 27 => "Too little chance to enjoy radio or television",
    28 => "Having feelings of extreme loneliness", 29 => "Finding it difficult to relax", 30 => "Weak in spelling or grammar",
    31 => "Doubting the value of a college degree", 32 => "Teacher lacking grasp of subject matter", 33 => "Not getting enough sleep",
    34 => "Too little money for clothes", 35 => "Too little time to myself", 36 => "Being timid or shy",
    37 => "Moodiness, 'having the blues'", 38 => "Slow in reading", 39 => "Unable to enter desired vocation",
    40 => "Teachers lacking personality", 41 => "Not as strong and healthy as I should be", 42 => "Receiving too little help from home",
    43 => "Not using my leisure time well", 44 => "Being ill at ease with other people", 45 => "Failing in so many thing I try to do",
    46 => "Not knowing how to study effectively", 47 => "Enrolled in the wrong curriculum", 48 => "Hard to study in living quarters",
    49 => "Allergies (hay fever, asthma, hives, etc.)", 50 => "Having less money than my friends", 51 => "Wanting more change for self-expression",
    52 => "Having no close friends in college", 53 => "Too easily discouraged", 54 => "Easily distracted from my work",
    55 => "Wanting to change to another college", 56 => "Teacher too hard to understand", 57 => "Occasional pressure and pain in my head",
    58 => "Managing my finances poorly", 59 => "Missing someone back home", 60 => "Having bad luck",
    61 => "Not planning my work ahead", 62 => "Wanting part-time experience in my field", 63 => "Textbooks too hard to understand",
    64 => "Not getting enough outdoor air and sunshine", 65 => "Needing a part-time job now", 66 => "Sometimes wishing I'd never been born",
    67 => "Having a poor background for some subjects", 68 => "Doubting college prepares me for working", 69 => "Inadequate high school training",
    70 => "Poor posture", 71 => "Needing money for better health care", 72 => "Awkward in meeting people",
    73 => "Feelings too easily hurt", 74 => "Unhappy too much of the time", 75 => "Not spending enough time in study",
    76 => "Wondering if I'll be successful in life", 77 => "Not having a good college adviser", 78 => "Poor complexion or skin trouble",
    79 => "Needing to watch every penny I spend", 80 => "Awkward in making a date", 81 => "Being talked about",
    82 => "Forgetting things", 83 => "Trouble organizing term papers", 84 => "Not knowing what I really want",
    85 => "Not getting individual help from teachers", 86 => "Too short", 87 => "Family worried about finances",
    88 => "Slow in getting acquainted with people", 89 => "Worrying how I impress people", 90 => "Having a certain nervous habit",
    91 => "Trouble in outlining or note-taking", 92 => "Trying to combine marriage and a career", 93 => "Not enough chances to talk to teachers",
    94 => "Too tall", 95 => "Disliking financial dependence on others", 96 => "In too few student activities",
    97 => "Feeling inferior", 98 => "Trouble with oral reports", 99 => "Teachers lacking interest in students",
    100 => "Not very attractive physically", 101 => "Financially unable to get married", 102 => "Boring weekends",
    103 => "Frequent sore throat", 104 => "Working late night on a job", 105 => "Wanting to learn how to dance",
    106 => "Being stubborn or obstinate", 107 => "Losing my temper", 108 => "Not getting studies done on time",
    109 => "Is further education worthwhile", 110 => "Classes too large", 111 => "Frequent colds",
    112 => "Living in an inconvenient location", 113 => "Wanting to improve my appearance", 114 => "Getting into arguments",
    115 => "Being careless", 116 => "Unable to concentrate well", 117 => "Not knowing where I belong in the world",
    118 => "Not enough class discussion", 119 => "Nose or sinus trouble", 120 => "Transportation or commuting difficulty",
    121 => "Want to improve my manners or etiquette", 122 => "Speaking or acting without thinking", 123 => "Being lazy",
    124 => "Unable to express myself well in words", 125 => "Needing to decide on an occupation", 126 => "Classes run too much like high school",
    127 => "Speech handicap (stuttering, etc.)", 128 => "Lacking privacy in living quarters", 129 => "Trouble in keeping a conversation going",
    130 => "Sometimes acting childish or immature", 131 => "Tending to exaggerate too much", 132 => "Needing information about occupations",
    133 => "Too much work required in some courses", 134 => "Weak eyes", 135 => "Not taking things seriously enough",
    136 => "Needing to know my vocational abilities", 137 => "Teacher too theoretical", 138 => "Frequent headaches",
    139 => "Too little money for recreation", 140 => "Lacking skill in sports and games", 141 => "Disliking someone",
    142 => "Afred of making mistakes", 143 => "Worrying about examinations", 144 => "Deciding whether to leave college for a job",
    145 => "Some courses poorly organize", 146 => "Sometimes feeling faint or dizzy", 147 => "No steady income",
    148 => "Too little change to enjoy nature", 149 => "Being dislike by someone", 150 => "Can't make up my mind about things",
    151 => "Slow with theories and abstractions", 152 => "Doubting I can get a job in chosen vocation", 153 => "Courses too unrelated to each other",
    154 => "Glandular disorders (thyroid, lymph, etc.)", 155 => "Unsure of my future financial support", 156 => "Too little change to pursue a hobby",
    157 => "Feeling that no one understands me", 158 => "Lacking self-confidence", 159 => "Weak in logical reasoning",
    160 => "Wanting advice on next steps after college", 161 => "Too many rules and regulations", 162 => "Too little chance to read what I like",
    163 => "Having no one to tell my troubles to", 164 => "Can't forget an unpleasant experience", 165 => "Not smart enough in scholastics ways",
    166 => "Choosing best courses to prepare for a job", 167 => "Unable to take courses I want", 168 => "Want more meaning in debates w/ people",
    169 => "Finding it hard to talk about my troubles", 170 => "Feeling life has given me a 'raw' deal", 171 => "Fearing failure in college",
    172 => "Choosing best courses to prepare for a job", 173 => "Forced to take courses I don't like", 174 => "Having considerable trouble with my teeth",
    175 => "Needing a job during vacations", 176 => "Too little chance to do what I want to do", 177 => "Too self-centered",
    178 => "Too many personal problems", 179 => "Not having a well-planned college program", 180 => "Afraid of unemployment after graduation",
    181 => "Grades unfair as measure of ability", 182 => "Bothered by a physical handicap", 183 => "Doing more outside work than is necessary",
    184 => "Too little social life", 185 => "Hurting other people's feelings", 186 => "Too easily moved to tears",
    187 => "Poor memory", 188 => "Not knowing how to look for a job", 189 => "Unfair tests",
    190 => "Needing medical advice", 191 => "Getting low wages", 192 => "Too much social life",
    193 => "Too easily led by other people", 194 => "Thought of suicide", 195 => "Slow in Mathematics",
    196 => "Campus lacking in recreational facilities", 197 => "Dissatisfied with my present job", 198 => "Nothing interesting to do in vacation",
    199 => "Lacking leadership ability", 200 => "Wanting to quit college"
);

$category_selected_items = [];
$category_selected_texts = [];
foreach ($categories as $category => $items) {
    $category_selected_items[$category] = [];
    $category_selected_texts[$category] = [];
    foreach ($items as $item) {
        if (is_array($selected_concerns) && in_array($item, $selected_concerns)) {
            $category_selected_items[$category][] = $item;
            if (isset($assessment_items[$item])) {
                $category_selected_texts[$category][] = $assessment_items[$item];
            }
        }
    }
}

$response = array(
    'id' => $assessment_id, // Add the assessment ID to the response
    // Convert from UTC to Asia/Manila for display
    'assessment_date' => (function() use ($assessment) {
        if (!empty($assessment['assessment_date'])) {
            try {
                $dt = new DateTime($assessment['assessment_date'], new DateTimeZone('UTC'));
                $dt->setTimezone(new DateTimeZone('Asia/Manila'));
                return $dt->format('Y-m-d H:i:s');
            } catch (Exception $e) {
                return $assessment['assessment_date'];
            }
        }
        return $assessment['assessment_date'];
    })(),
    'well_rounded' => $assessment['well_rounded'],
    'summary' => $assessment['summary'],
    'total_concerns' => is_array($selected_concerns) ? count($selected_concerns) : 0,
    'primary_concerns' => is_array($primary_concerns) ? count($primary_concerns) : 0,
    'category_scores' => $category_scores,
    'primary_category_scores' => $primary_category_scores,
    'top_categories' => $top_categories,
    'recommendations' => $recommendations,
    'selected_concerns' => $selected_concerns,
    'primary_concerns_list' => $primary_concerns,
    'category_selected_items' => $category_selected_items,
    'category_selected_item_texts' => $category_selected_texts
);

$conn->close();

header('Content-Type: application/json');
echo json_encode($response);
?>