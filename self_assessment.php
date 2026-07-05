<?php
// Start the session
session_start();
require_once __DIR__ . '/config.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: landing.php');
    exit();
}

// Ensure the session variable is set
if (!isset($_SESSION['username'])) {
    echo "Username not set in session.";
    exit();
}

$username = $_SESSION['username'];

// Database connection
$servername = DB_HOST;
$db_username = DB_USERNAME;
$db_password = DB_PASSWORD;
$dbname = DB_NAME;

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user_id from database using username
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    $_SESSION['user_id'] = $user_id;
} else {
    echo "User not found.";
    exit();
}
$stmt->close();

// Handle step navigation
$current_step = 1;
if (isset($_GET['step'])) {
    $current_step = (int)$_GET['step'];
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['concerns']) && $current_step === 1) {
        // Store concerns in session for step 2
        $_SESSION['selected_concerns'] = $_POST['concerns'];
        header('Location: self_assessment.php?step=2');
        exit();
    } elseif (isset($_POST['primary_concerns']) && $current_step === 2) {
        // Store primary concerns and move to step 3
        $_SESSION['primary_concerns'] = $_POST['primary_concerns'];
        header('Location: self_assessment.php?step=3');
        exit();
    } elseif ($current_step === 3) {
        // Final submission with primary concerns and summary
        $primary_concerns = isset($_SESSION['primary_concerns']) ? $_SESSION['primary_concerns'] : [];
        $well_rounded = isset($_POST['well_rounded']) ? $conn->real_escape_string($_POST['well_rounded']) : '';
        $summary = isset($_POST['summary']) ? $conn->real_escape_string($_POST['summary']) : '';
        $selected_concerns = isset($_SESSION['selected_concerns']) ? $_SESSION['selected_concerns'] : [];
        
        // Convert arrays to JSON strings for storage
        $concerns_json = json_encode($selected_concerns);
        $primary_concerns_json = json_encode($primary_concerns);
        
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO mooney_assessments (user_id, concerns_selected, primary_concerns, well_rounded, summary, assessment_date) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("issss", $user_id, $concerns_json, $primary_concerns_json, $well_rounded, $summary);
        
        if ($stmt->execute()) {
            // Generate data-driven results
            $results = generateResults($selected_concerns, $primary_concerns);
            // Include student's Step 3 answers for results/history rendering
            $results['summary'] = $summary;
            $results['well_rounded'] = $well_rounded;
            $_SESSION['assessment_results'] = $results;
            
            // Clear session data
            unset($_SESSION['selected_concerns']);
            unset($_SESSION['primary_concerns']);
            
            // Redirect to results page
            header('Location: assessment_results.php');
            exit();
        } else {
            $error_message = "Error: " . $stmt->error;
        }
        
        $stmt->close();
    }
}

// Function to generate data-driven results
function generateResults($selected_concerns, $primary_concerns) {
    // Define categories and their associated item numbers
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
            if (in_array($item, $selected_concerns)) {
                $category_scores[$category]++;
            }
            if (in_array($item, $primary_concerns)) {
                $primary_category_scores[$category]++;
            }
        }
    }
    
    // Get top 3 categories
    arsort($category_scores);
    $top_categories = array_slice($category_scores, 0, 3, true);
    
    // Personalized recommendations removed; no recommendations are generated
    
    return array(
        'category_scores' => $category_scores,
        'primary_category_scores' => $primary_category_scores,
        'top_categories' => $top_categories,
        'recommendations' => array(),
        'total_concerns' => count($selected_concerns),
        'primary_concerns' => count($primary_concerns),
        'selected_concerns' => $selected_concerns,
        'primary_concerns_list' => $primary_concerns
    );
}

// Function to get assessment history for the user
function getAssessmentHistory($conn, $user_id) {
    $history = array();
    $stmt = $conn->prepare("SELECT id, assessment_date, concerns_selected, primary_concerns, well_rounded, summary FROM mooney_assessments WHERE user_id = ? ORDER BY assessment_date DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
    
    $stmt->close();
    return $history;
}

// Get assessment history for the current user
$assessment_history = getAssessmentHistory($conn, $user_id);

// Complete list of all 200 Mooney Assessment items
$assessment_items = array(
    1 => "Feeling tired much of the time",
    2 => "Going into debt for college expenses",
    3 => "Not enough time for recreation",
    4 => "Losing friends",
    5 => "Taking things too seriously",
    6 => "Forgetting things I've learned in school",
    7 => "Restless at delay in starting life work",
    8 => "College too indifferent to student needs",
    9 => "Being underweight",
    10 => "Graduation threatened by lack of funds",
    11 => "Too little chance to get into sports",
    12 => "Wanting to be more popular",
    13 => "Worrying about unimportant things",
    14 => "Getting low grades",
    15 => "Doubting wisdom of my vocational choice",
    16 => "Dull classes",
    17 => "Being overweight",
    18 => "Needing money for graduate training",
    19 => "Too little chance to enjoy art or music",
    20 => "Being left out of things",
    21 => "Nervousness",
    22 => "Weak in writing",
    23 => "Purpose in going to college not clear",
    24 => "Too many poor teachers",
    25 => "Not getting enough exercise",
    26 => "Too many financial problems",
    27 => "Too little chance to enjoy radio or television",
    28 => "Having feelings of extreme loneliness",
    29 => "Finding it difficult to relax",
    30 => "Weak in spelling or grammar",
    31 => "Doubting the value of a college degree",
    32 => "Teacher lacking grasp of subject matter",
    33 => "Not getting enough sleep",
    34 => "Too little money for clothes",
    35 => "Too little time to myself",
    36 => "Being timid or shy",
    37 => "Moodiness, 'having the blues'",
    38 => "Slow in reading",
    39 => "Unable to enter desired vocation",
    40 => "Teachers lacking personality",
    41 => "Not as strong and healthy as I should be",
    42 => "Receiving too little help from home",
    43 => "Not using my leisure time well",
    44 => "Being ill at ease with other people",
    45 => "Failing in so many thing I try to do",
    46 => "Not knowing how to study effectively",
    47 => "Enrolled in the wrong curriculum",
    48 => "Hard to study in living quarters",
    49 => "Allergies (hay fever, asthma, hives, etc.)",
    50 => "Having less money than my friends",
    51 => "Wanting more change for self-expression",
    52 => "Having no close friends in college",
    53 => "Too easily discouraged",
    54 => "Easily distracted from my work",
    55 => "Wanting to change to another college",
    56 => "Teacher too hard to understand",
    57 => "Occasional pressure and pain in my head",
    58 => "Managing my finances poorly",
    59 => "Missing someone back home",
    60 => "Having bad luck",
    61 => "Not planning my work ahead",
    62 => "Wanting part-time experience in my field",
    63 => "Textbooks too hard to understand",
    64 => "Not getting enough outdoor air and sunshine",
    65 => "Needing a part-time job now",
    66 => "Sometimes wishing I'd never been born",
    67 => "Having a poor background for some subjects",
    68 => "Doubting college prepares me for working",
    69 => "Inadequate high school training",
    70 => "Poor posture",
    71 => "Needing money for better health care",
    72 => "Awkward in meeting people",
    73 => "Feelings too easily hurt",
    74 => "Unhappy too much of the time",
    75 => "Not spending enough time in study",
    76 => "Wondering if I'll be successful in life",
    77 => "Not having a good college adviser",
    78 => "Poor complexion or skin trouble",
    79 => "Needing to watch every penny I spend",
    80 => "Awkward in making a date",
    81 => "Being talked about",
    82 => "Forgetting things",
    83 => "Trouble organizing term papers",
    84 => "Not knowing what I really want",
    85 => "Not getting individual help from teachers",
    86 => "Too short",
    87 => "Family worried about finances",
    88 => "Slow in getting acquainted with people",
    89 => "Worrying how I impress people",
    90 => "Having a certain nervous habit",
    91 => "Trouble in outlining or note-taking",
    92 => "Trying to combine marriage and a career",
    93 => "Not enough chances to talk to teachers",
    94 => "Too tall",
    95 => "Disliking financial dependence on others",
    96 => "In too few student activities",
    97 => "Feeling inferior",
    98 => "Trouble with oral reports",
    99 => "Teachers lacking interest in students",
    100 => "Not very attractive physically",
    101 => "Financially unable to get married",
    102 => "Boring weekends",
    103 => "Frequent sore throat",
    104 => "Working late night on a job",
    105 => "Wanting to learn how to dance",
    106 => "Being stubborn or obstinate",
    107 => "Losing my temper",
    108 => "Not getting studies done on time",
    109 => "Is further education worthwhile",
    110 => "Classes too large",
    111 => "Frequent colds",
    112 => "Living in an inconvenient location",
    113 => "Wanting to improve my appearance",
    114 => "Getting into arguments",
    115 => "Being careless",
    116 => "Unable to concentrate well",
    117 => "Not knowing where I belong in the world",
    118 => "Not enough class discussion",
    119 => "Nose or sinus trouble",
    120 => "Transportation or commuting difficulty",
    121 => "Want to improve my manners or etiquette",
    122 => "Speaking or acting without thinking",
    123 => "Being lazy",
    124 => "Unable to express myself well in words",
    125 => "Needing to decide on an occupation",
    126 => "Classes run too much like high school",
    127 => "Speech handicap (stuttering, etc.)",
    128 => "Lacking privacy in living quarters",
    129 => "Trouble in keeping a conversation going",
    130 => "Sometimes acting childish or immature",
    131 => "Tending to exaggerate too much",
    132 => "Needing information about occupations",
    133 => "Too much work required in some courses",
    134 => "Weak eyes",
    135 => "Not taking things seriously enough",
    136 => "Needing to know my vocational abilities",
    137 => "Teacher too theoretical",
    138 => "Frequent headaches",
    139 => "Too little money for recreation",
    140 => "Lacking skill in sports and games",
    141 => "Disliking someone",
    142 => "Afred of making mistakes",
    143 => "Worrying about examinations",
    144 => "Deciding whether to leave college for a job",
    145 => "Some courses poorly organize",
    146 => "Sometimes feeling faint or dizzy",
    147 => "No steady income",
    148 => "Too little change to enjoy nature",
    149 => "Being dislike by someone",
    150 => "Can't make up my mind about things",
    151 => "Slow with theories and abstractions",
    152 => "Doubting I can get a job in chosen vocation",
    153 => "Courses too unrelated to each other",
    154 => "Glandular disorders (thyroid, lymph, etc.)",
    155 => "Unsure of my future financial support",
    156 => "Too little change to pursue a hobby",
    157 => "Feeling that no one understands me",
    158 => "Lacking self-confidence",
    159 => "Weak in logical reasoning",
    160 => "Wanting advice on next steps after college",
    161 => "Too many rules and regulations",
    162 => "Too little chance to read what I like",
    163 => "Having no one to tell my troubles to",
    164 => "Can't forget an unpleasant experience",
    165 => "Not smart enough in scholastics ways",
    166 => "Choosing best courses to prepare for a job",
    167 => "Unable to take courses I want",
    168 => "Want more meaning in debates w/ people",
    169 => "Finding it hard to talk about my troubles",
    170 => "Feeling life has given me a 'raw' deal",
    171 => "Fearing failure in college",
    172 => "Choosing best courses to prepare for a job",
    173 => "Forced to take courses I don't like",
    174 => "Having considerable trouble with my teeth",
    175 => "Needing a job during vacations",
    176 => "Too little chance to do what I want to do",
    177 => "Too self-centered",
    178 => "Too many personal problems",
    179 => "Not having a well-planned college program",
    180 => "Afraid of unemployment after graduation",
    181 => "Grades unfair as measure of ability",
    182 => "Bothered by a physical handicap",
    183 => "Doing more outside work than is necessary",
    184 => "Too little social life",
    185 => "Hurting other people's feelings",
    186 => "Too easily moved to tears",
    187 => "Poor memory",
    188 => "Not knowing how to look for a job",
    189 => "Unfair tests",
    190 => "Needing medical advice",
    191 => "Getting low wages",
    192 => "Too much social life",
    193 => "Too easily led by other people",
    194 => "Thought of suicide",
    195 => "Slow in Mathematics",
    196 => "Campus lacking in recreational facilities",
    197 => "Dissatisfied with my present job",
    198 => "Nothing interesting to do in vacation",
    199 => "Lacking leadership ability",
    200 => "Wanting to quit college",
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>TheraCare - Self Assessment</title>

    <!-- CDN Links (CSS) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <!-- External CSS -->
    <link href="styles.css" rel="stylesheet"/>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <!-- Add SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        .swal-wide-modal {
            max-width: 1000px !important;
            width: 1000px !important;
        }
        
        @media (max-width: 1024px) {
            .swal-wide-modal {
                max-width: 95vw !important;
                width: 95vw !important;
            }
        }
        
        @media (max-width: 768px) {
            .swal-wide-modal {
                max-width: 98vw !important;
                width: 98vw !important;
            }
        }
        
        .assessment-container {
            max-height: 60vh;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            padding: 10px;
        }
        .item-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 10px;
        }
        .assessment-item {
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            margin-bottom: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .assessment-item:hover {
            background-color: #f0f9ff;
        }
        .assessment-item.selected {
            background-color: #dbeafe;
            border-color: #3b82f6;
            transform: scale(1.02);
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2);
        }
        .assessment-item.primary {
            background-color: #bfdbfe;
            border-color: #1d4ed8;
            font-weight: bold;
        }
        .btn-disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .btn-enabled {
            opacity: 1;
            cursor: pointer;
        }
        button {
            transition: all 0.3s ease;
        }
        .search-box {
            margin-bottom: 15px;
        }
        .progress-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            position: relative;
        }
        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2;
        }
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 8px;
            border: 3px solid #e5e7eb;
        }
        .step-label {
            font-size: 14px;
            color: #6b7280;
        }
        .progress-step.active .step-number {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }
        .progress-step.completed .step-number {
            background-color: #10b981;
            color: white;
            border-color: #10b981;
        }
        .progress-step.active .step-label,
        .progress-step.completed .step-label {
            color: #111827;
            font-weight: 500;
        }
        .progress-bar {
            position: absolute;
            top: 20px;
            left: 0;
            height: 4px;
            background-color: #e5e7eb;
            width: 100%;
            z-index: 1;
        }
        .progress-fill {
            height: 100%;
            background-color: #3b82f6;
            transition: width 0.3s ease;
        }
        .history-item {
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 0;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .history-item:hover {
            background-color: #f0f9ff;
        }
        .history-item:last-child {
            border-bottom: none;
        }
        .progress-bar-small {
            height: 10px;
            background-color: #e5e7eb;
            border-radius: 5px;
            overflow: hidden;
        }
        .progress-fill-small {
            height: 100%;
            background-color: #3b82f6;
            transition: width 0.3s ease;
        }
        .category-card {
            transition: all 0.3s ease;
        }
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .swal2-popup {
            border-radius: 12px;
        }
        .swal2-html-container {
            max-height: 70vh;
            overflow-y: auto;
        }
        .category-filter-btn {
            transition: all 0.3s ease;
        }
        .category-filter-btn.active {
            background-color: #3b82f6 !important;
            color: white !important;
        }
        .category-section {
            transition: all 0.3s ease;
        }
        .category-section.hidden {
            display: none;
        }
        .category-header {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .category-header:hover {
            background: linear-gradient(to right, #dbeafe, #bfdbfe);
        }
    </style>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen m-0 p-0">

<!-- Full page layout wrapper -->
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-blue-900 text-white lg:fixed lg:top-0 lg:left-0 lg:h-screen overflow-y-auto 
        fixed inset-y-0 left-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 z-50">
        <div class="h-24 flex items-center justify-center border-b border-blue-800">
            <h1 class="text-4xl font-normal">
                <span class="text-cyan-400 font-bold underline-thera">Thera</span>Care
            </h1>
        </div>
        <nav class="flex flex-col mt-4 space-y-1">
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="home.php">
                <lord-icon src="https://cdn.lordicon.com/wmwqvixz.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Home</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="appointment.php">
                <lord-icon src="https://cdn.lordicon.com/wmlleaaf.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Appointments</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="learningmaterials.php">
                <lord-icon src="https://cdn.lordicon.com/omiqopzf.json" trigger="morph" state="morph-book" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Learning Materials</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="#contact">
                <lord-icon src="https://cdn.lordicon.com/jnzhohhs.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>About Us</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="#contact">
                <lord-icon src="https://cdn.lordicon.com/srsgifqc.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Contact</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="profile.php">
                <lord-icon src="https://cdn.lordicon.com/hrjifpbq.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Profile</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="landing.php">
                <lord-icon src="https://cdn.lordicon.com/gwvmctbb.json" trigger="hover" stroke="bold" colors="primary:#ffffff,secondary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Logout</span>
            </a>
        </nav>
        <!-- Close Button (Visible only on mobile view) -->
        <button id="closeSidebarBtn" class="lg:hidden absolute top-0 right-0 p-4 text-white">
            <i class="fas fa-times"></i>
        </button>
    </aside>

    <!-- Main content wrapper -->
    <div class="flex-1 lg:ml-64 ml-0 w-full">
        <!-- Mobile Hamburger Button -->
        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 
                    backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>

        <!-- Main content -->
        <main class="flex flex-col w-full p-4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold">Self Assessment Test</h1>
                <button id="historyBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded flex items-center">
                    <i class="fas fa-history mr-2"></i>View History
                </button>
            </div>
            
            <!-- Progress Indicator -->
            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo ($current_step - 1) * 50; ?>%"></div>
                </div>
                <div class="progress-step <?php echo $current_step >= 1 ? 'completed' : ''; ?> <?php echo $current_step == 1 ? 'active' : ''; ?>">
                    <div class="step-number">1</div>
                    <div class="step-label">Select Concerns</div>
                </div>
                <div class="progress-step <?php echo $current_step >= 2 ? 'completed' : ''; ?> <?php echo $current_step == 2 ? 'active' : ''; ?>">
                    <div class="step-number">2</div>
                    <div class="step-label">Primary Concerns</div>
                </div>
                <div class="progress-step <?php echo $current_step >= 3 ? 'completed' : ''; ?> <?php echo $current_step == 3 ? 'active' : ''; ?>">
                    <div class="step-number">3</div>
                    <div class="step-label">Summary</div>
                </div>
            </div>
            
            <?php if (isset($error_message)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <!-- Step 1: Select concerns -->
            <?php if ($current_step === 1): ?>
            <form method="POST" action="self_assessment.php?step=1" id="step1Form">
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <h2 class="text-xl font-semibold mb-4">Step 1: Select Concerns</h2>
                    <p class="mb-4">Read the list of items carefully. If an item suggests something that is troubling you, click to select it.</p>
                    
                    <div class="search-box mb-4">
                        <input type="text" id="searchInput" placeholder="Search concerns..." class="w-full p-2 border border-gray-300 rounded">
                    </div>
                    
                    <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-blue-800 text-sm">
                            <i class="fas fa-info-circle mr-2"></i>
                            Click on any item that suggests something troubling you. You must select at least one concern to continue.
                        </p>
                    </div>
                    
                    <!-- Category Filter Tabs -->
                    <div class="mb-4">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <button type="button" class="category-filter-btn active bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium" data-category="all">
                                All Categories
                            </button>
                            <button type="button" class="category-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300" data-category="health">
                                Health
                            </button>
                            <button type="button" class="category-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300" data-category="financial">
                                Financial
                            </button>
                            <button type="button" class="category-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300" data-category="social">
                                Social
                            </button>
                            <button type="button" class="category-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300" data-category="emotional">
                                Emotional
                            </button>
                            <button type="button" class="category-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300" data-category="academic">
                                Academic
                            </button>
                            <button type="button" class="category-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300" data-category="career">
                                Career
                            </button>
                            <button type="button" class="category-filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300" data-category="institutional">
                                Institutional
                            </button>
                        </div>
                    </div>
                    
                    <div class="assessment-container">
                        <div id="itemsContainer">
                            <?php 
                            // Define categories and their associated item numbers (same as in generateResults function)
                            $categories = array(
                                'Health' => array(1, 9, 17, 21, 25, 33, 41, 49, 57, 64, 70, 78, 86, 94, 103, 111, 119, 127, 134, 138, 146, 154, 174, 182, 190),
                                'Financial' => array(2, 10, 18, 26, 34, 42, 50, 58, 65, 71, 79, 87, 95, 101, 104, 112, 120, 128, 139, 147, 155, 175, 183, 191),
                                'Social' => array(4, 12, 20, 28, 36, 44, 52, 59, 66, 72, 80, 88, 96, 102, 105, 113, 121, 129, 140, 149, 157, 163, 169, 177, 184, 192, 199),
                                'Emotional' => array(5, 13, 29, 37, 45, 53, 60, 67, 73, 81, 89, 97, 106, 114, 122, 130, 141, 150, 158, 164, 170, 178, 185, 193, 200),
                                'Academic' => array(6, 14, 22, 30, 38, 46, 54, 61, 68, 75, 82, 91, 98, 108, 116, 124, 131, 136, 143, 151, 159, 165, 171, 179, 187, 195),
                                'Career' => array(7, 15, 23, 31, 39, 47, 55, 62, 69, 76, 84, 92, 100, 109, 117, 125, 132, 137, 144, 152, 160, 166, 172, 180, 188, 197),
                                'Institutional' => array(8, 16, 24, 32, 40, 56, 63, 77, 85, 93, 99, 110, 118, 126, 133, 145, 153, 161, 167, 173, 181, 189, 196)
                            );
                            
                            // Display items by category
                            foreach ($categories as $category_name => $item_numbers): 
                                $category_lower = strtolower($category_name);
                            ?>
                                <div class="category-section mb-6" data-category="<?php echo $category_lower; ?>">
                                    <div class="category-header bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-t-lg border border-blue-200">
                                        <h3 class="text-lg font-semibold text-blue-900 flex items-center">
                                            <span><?php echo $category_name; ?> Concerns</span>
                                            <span class="ml-auto text-sm font-normal text-blue-600"><?php echo count($item_numbers); ?> items</span>
                                        </h3>
                                    </div>
                                    <div class="category-items bg-white border-l border-r border-b border-blue-200 rounded-b-lg p-4">
                                        <div class="item-grid">
                                            <?php foreach ($item_numbers as $number): 
                                                if (isset($assessment_items[$number])):
                                                    $text = $assessment_items[$number];
                                $is_selected = isset($_SESSION['selected_concerns']) && in_array($number, $_SESSION['selected_concerns']);
                            ?>
                                                <div class="assessment-item <?php echo $is_selected ? 'selected' : ''; ?>" data-id="<?php echo $number; ?>" data-text="<?php echo htmlspecialchars(strtolower($text)); ?>" data-category="<?php echo $category_lower; ?>">
                                    <label class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <input type="checkbox" name="concerns[]" value="<?php echo $number; ?>" class="hidden concern-checkbox" <?php echo $is_selected ? 'checked' : ''; ?>>
                                            <span class="ml-2"><?php echo $number . ". " . $text; ?></span>
                                        </div>
                                        <i class="fas fa-check text-blue-600 opacity-0 transition-opacity duration-200 <?php echo $is_selected ? 'opacity-100' : ''; ?>"></i>
                                    </label>
                                                </div>
                                            <?php 
                                                endif;
                                            endforeach; 
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="mt-4 text-center">
                        <p id="selectionCount" class="text-gray-600 text-sm">
                            No concerns selected
                        </p>
                    </div>
                    
                    <div class="mt-6 flex justify-between">
                        <button type="button" class="bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded cursor-not-allowed" disabled>
                            Previous
                        </button>
                        <button type="submit" id="nextBtn" class="bg-gray-400 text-white font-bold py-2 px-4 rounded btn-disabled" disabled>
                            Next
                        </button>
                    </div>
                </div>
            </form>
            <?php endif; ?>
            
            <!-- Step 2: Select primary concerns -->
            <?php if ($current_step === 2 && isset($_SESSION['selected_concerns'])): ?>
            <form method="POST" action="self_assessment.php?step=2">
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <h2 class="text-xl font-semibold mb-4">Step 2: Select Primary Concerns</h2>
                    <p class="mb-4">Review your selected items and mark the ones that are of most concern to you.</p>
                    
                    <div class="assessment-container">
                        <div class="item-grid" id="primaryItemsContainer">
                            <?php 
                            $selected_concerns = $_SESSION['selected_concerns'];
                            foreach ($selected_concerns as $number): 
                                if (isset($assessment_items[$number])):
                            ?>
                                <div class="assessment-item" data-id="<?php echo $number; ?>">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="primary_concerns[]" value="<?php echo $number; ?>" class="hidden primary-checkbox">
                                        <span class="ml-2"><?php echo $number . ". " . $assessment_items[$number]; ?></span>
                                    </label>
                                </div>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-between">
                        <a href="self_assessment.php?step=1" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Previous
                        </a>
                        <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded">
                            Next
                        </button>
                    </div>
                </div>
            </form>
            <?php elseif ($current_step === 2): ?>
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <p>No concerns selected. Please <a href="self_assessment.php?step=1" class="text-blue-600 underline">go back to step 1</a> to select concerns.</p>
                </div>
            <?php endif; ?>
            
            <!-- Step 3: Summary -->
            <?php if ($current_step === 3 && isset($_SESSION['selected_concerns']) && isset($_SESSION['primary_concerns'])): ?>
            <form method="POST" action="self_assessment.php?step=3">
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <h2 class="text-xl font-semibold mb-4">Step 3: Summary</h2>
                    
                    <div class="mb-4">
                        <p class="mb-2">Do you feel that the items you have marked on the list give a well-rounded picture of your concerns?</p>
                        <label class="inline-flex items-center mr-4">
                            <input type="radio" name="well_rounded" value="yes" class="form-radio" required>
                            <span class="ml-2">Yes</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="well_rounded" value="no" class="form-radio" required>
                            <span class="ml-2">No</span>
                        </label>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block mb-2">How would you summarize your main areas of concern in your own words? Be specific.</label>
                        <textarea name="summary" rows="5" class="w-full p-2 border border-gray-300 rounded" required></textarea>
                    </div>
                    
                    <div class="mt-6 flex justify-between">
                        <a href="self_assessment.php?step=2" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Previous
                        </a>
                        <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded">
                            Submit Assessment
                        </button>
                    </div>
                </div>
            </form>
            <?php elseif ($current_step === 3): ?>
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <p>Session data missing. Please <a href="self_assessment.php?step=1" class="text-blue-600 underline">start over</a>.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- JavaScript for the assessment process -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove numeric prefixes like "123. " from item labels (frontend only)
    function stripNumbersFromItemLabels() {
        const step1Labels = document.querySelectorAll('#itemsContainer .assessment-item label .ml-2');
        const step2Labels = document.querySelectorAll('#primaryItemsContainer .assessment-item label .ml-2');
        const allLabels = [...step1Labels, ...step2Labels];
        allLabels.forEach(span => {
            if (!span || !span.textContent) return;
            span.textContent = span.textContent.replace(/^\s*\d+\.\s*/, '');
        });
    }
    stripNumbersFromItemLabels();
    // Category filtering functionality
    const categoryFilterBtns = document.querySelectorAll('.category-filter-btn');
    const categorySections = document.querySelectorAll('.category-section');
    
    categoryFilterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const selectedCategory = this.getAttribute('data-category');
            
            // Update active button
            categoryFilterBtns.forEach(b => {
                b.classList.remove('active', 'bg-blue-600', 'text-white');
                b.classList.add('bg-gray-200', 'text-gray-700');
            });
            this.classList.add('active', 'bg-blue-600', 'text-white');
            this.classList.remove('bg-gray-200', 'text-gray-700');
            
            // Show/hide category sections
            categorySections.forEach(section => {
                const sectionCategory = section.getAttribute('data-category');
                if (selectedCategory === 'all' || sectionCategory === selectedCategory) {
                    section.classList.remove('hidden');
                } else {
                    section.classList.add('hidden');
                }
            });
        });
    });
    
    // Search functionality for step 1
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        const itemsContainer = document.getElementById('itemsContainer');
        const items = itemsContainer.querySelectorAll('.assessment-item');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            items.forEach(item => {
                const itemText = item.getAttribute('data-text');
                const parentSection = item.closest('.category-section');
                
                if (itemText.includes(searchTerm)) {
                    item.style.display = 'block';
                    // Show the parent section if it contains matching items
                    if (parentSection) {
                        parentSection.classList.remove('hidden');
                    }
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Hide sections that have no visible items
            categorySections.forEach(section => {
                const visibleItems = section.querySelectorAll('.assessment-item[style*="block"], .assessment-item:not([style*="none"])');
                if (visibleItems.length === 0 && searchTerm !== '') {
                    section.classList.add('hidden');
                }
            });
        });
    }
    
    // Item selection functionality for step 1
    const items = document.querySelectorAll('#itemsContainer .assessment-item');
    const nextBtn = document.getElementById('nextBtn');
    
    if (items.length > 0) {
        items.forEach(item => {
            item.addEventListener('click', function() {
                const checkbox = this.querySelector('.concern-checkbox');
                const checkIcon = this.querySelector('.fa-check');
                checkbox.checked = !checkbox.checked;
                
                if (checkbox.checked) {
                    this.classList.add('selected');
                    if (checkIcon) checkIcon.classList.add('opacity-100');
                } else {
                    this.classList.remove('selected');
                    if (checkIcon) checkIcon.classList.remove('opacity-100');
                }
                
                // Check if any items are selected and enable/disable next button
                updateNextButtonState();
            });
        });
        
        // Function to update next button state
        function updateNextButtonState() {
            const selectedItems = document.querySelectorAll('.concern-checkbox:checked');
            const selectionCount = document.getElementById('selectionCount');
            
            // Update selection count display
            if (selectedItems.length === 0) {
                selectionCount.textContent = 'No concerns selected';
                selectionCount.className = 'text-gray-600 text-sm';
            } else if (selectedItems.length === 1) {
                selectionCount.textContent = '1 concern selected';
                selectionCount.className = 'text-blue-600 text-sm font-medium';
            } else {
                selectionCount.textContent = `${selectedItems.length} concerns selected`;
                selectionCount.className = 'text-blue-600 text-sm font-medium';
            }
            
            // Update category headers with selection counts
            categorySections.forEach(section => {
                const categoryItems = section.querySelectorAll('.concern-checkbox');
                const selectedCategoryItems = section.querySelectorAll('.concern-checkbox:checked');
                const categoryHeader = section.querySelector('.category-header h3 span:last-child');
                
                if (categoryHeader && selectedCategoryItems.length > 0) {
                    const originalText = categoryHeader.textContent.split(' items')[0];
                    categoryHeader.textContent = `${originalText} items (${selectedCategoryItems.length} selected)`;
                    categoryHeader.className = 'ml-auto text-sm font-normal text-green-600';
                } else if (categoryHeader) {
                    const originalText = categoryHeader.textContent.split(' items')[0];
                    categoryHeader.textContent = `${originalText} items`;
                    categoryHeader.className = 'ml-auto text-sm font-normal text-blue-600';
                }
            });
            
            // Update button state
            if (selectedItems.length > 0) {
                nextBtn.disabled = false;
                nextBtn.classList.remove('bg-gray-400', 'cursor-not-allowed', 'btn-disabled');
                nextBtn.classList.add('bg-blue-900', 'hover:bg-blue-800', 'btn-enabled');
            } else {
                nextBtn.disabled = true;
                nextBtn.classList.remove('bg-blue-900', 'hover:bg-blue-800', 'btn-enabled');
                nextBtn.classList.add('bg-gray-400', 'cursor-not-allowed', 'btn-disabled');
            }
        }
        
        // Initialize button state
        updateNextButtonState();
        
        // Form validation for step 1
        const step1Form = document.getElementById('step1Form');
        if (step1Form) {
            step1Form.addEventListener('submit', function(e) {
                const selectedItems = document.querySelectorAll('.concern-checkbox:checked');
                if (selectedItems.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one concern before continuing.');
                    return false;
                }
                
                // Show loading state
                const nextBtn = document.getElementById('nextBtn');
                nextBtn.disabled = true;
                nextBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
            });
        }
    }
    
    // Item selection functionality for step 2
    const primaryItems = document.querySelectorAll('#primaryItemsContainer .assessment-item');
    if (primaryItems.length > 0) {
        primaryItems.forEach(item => {
            item.addEventListener('click', function() {
                const checkbox = this.querySelector('.primary-checkbox');
                checkbox.checked = !checkbox.checked;
                
                if (checkbox.checked) {
                    this.classList.add('primary');
                } else {
                    this.classList.remove('primary');
                }
            });
        });
    }
    
    // Form validation for step 2
    const step2Form = document.querySelector('form[action="self_assessment.php?step=2"]');
    if (step2Form) {
        step2Form.addEventListener('submit', function(e) {
            const primarySelected = document.querySelectorAll('.primary-checkbox:checked');
            if (primarySelected.length === 0) {
                e.preventDefault();
                alert('Please select at least one primary concern before continuing.');
                return false;
            }
        });
    }
    
    // Store all assessments for filtering
    let allAssessments = [];

    // History button functionality
    const historyBtn = document.getElementById('historyBtn');
    if (historyBtn) {
        historyBtn.addEventListener('click', function() {
            showAssessmentHistoryModal();
        });
    }

    // Function to show assessment history modal with filtering
    function showAssessmentHistoryModal() {
        // Show loading state
        Swal.fire({
            title: 'Loading Assessment History',
            text: 'Please wait while we retrieve your assessment history...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });
        
        // Fetch assessment history via AJAX
        fetch('get_assessment_history.php')
            .then(response => response.json())
            .then(data => {
                Swal.close();
                
                allAssessments = data || [];
                
                if (allAssessments.length === 0) {
                    Swal.fire({
                        title: 'No Assessment History',
                        text: 'You have not completed any assessments yet.',
                        icon: 'info'
                    });
                    return;
                }
                
                // Show history modal with filtering
                showFilteredHistoryModal(allAssessments, 'all');
            })
            .catch(error => {
                Swal.close();
                Swal.fire({
                    title: 'Error',
                    text: 'Failed to load assessment history. Please try again.',
                    icon: 'error'
                });
                console.error('Error:', error);
            });
    }

    // Function to show filtered history modal
    function showFilteredHistoryModal(assessments, currentFilter = 'all') {
        const filteredAssessments = filterAssessmentsByDate(assessments, currentFilter);
        
        // Create filter HTML
        const filterHTML = `
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <h4 class="font-semibold mb-4 flex items-center text-gray-700">
                    <i class="fas fa-filter text-blue-600 mr-2"></i>
                    Filter by Date
                </h4>
                <div class="space-y-4">
                    <!-- Quick Filter Buttons -->
                    <div class="flex flex-wrap gap-2">
                        <button class="date-filter-btn px-4 py-2 rounded text-sm font-medium transition-colors ${currentFilter === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700'}" data-filter="all">All Time</button>
                        <button class="date-filter-btn px-4 py-2 rounded text-sm font-medium transition-colors ${currentFilter === 'this-month' ? 'bg-blue-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700'}" data-filter="this-month">This Month</button>
                        <button class="date-filter-btn px-4 py-2 rounded text-sm font-medium transition-colors ${currentFilter === 'last-month' ? 'bg-blue-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700'}" data-filter="last-month">Last Month</button>
                        <button class="date-filter-btn px-4 py-2 rounded text-sm font-medium transition-colors ${currentFilter === 'last-3-months' ? 'bg-blue-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700'}" data-filter="last-3-months">Last 3 Months</button>
                    </div>
                    
                    <!-- Custom Date Range -->
                    <div class="flex flex-wrap items-end gap-3">
                        <div class="flex items-center space-x-2 min-w-0">
                            <label class="text-sm font-medium text-gray-700 whitespace-nowrap">From:</label>
                            <input type="date" id="startDate" class="px-3 py-2 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent min-w-[140px]">
                        </div>
                        <div class="flex items-center space-x-2 min-w-0">
                            <label class="text-sm font-medium text-gray-700 whitespace-nowrap">To:</label>
                            <input type="date" id="endDate" class="px-3 py-2 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent min-w-[140px]">
                        </div>
                        <div class="flex gap-2">
                            <button id="applyCustomFilter" class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700 whitespace-nowrap">
                                <i class="fas fa-search mr-1"></i>Apply
                            </button>
                            <button id="clearDateFilter" class="bg-gray-500 text-white px-4 py-2 rounded text-sm hover:bg-gray-600 whitespace-nowrap">
                                <i class="fas fa-times mr-1"></i>Clear
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Active Filter Display -->
                <div id="activeFilterDisplay" class="mt-3 text-sm text-gray-600 ${currentFilter === 'all' ? 'hidden' : ''}">
                    <i class="fas fa-info-circle mr-1"></i>
                    <span id="activeFilterText">${getFilterText(currentFilter)}</span>
                </div>
            </div>
        `;

        // Create history content
        let historyHTML = `
            <div class="mb-4 flex justify-between items-center">
                <h4 class="font-semibold text-gray-800">Assessment History</h4>
                <div class="text-sm text-gray-500" id="assessmentCount">
                    ${filteredAssessments.length} of ${allAssessments.length} assessment${allAssessments.length !== 1 ? 's' : ''}
                </div>
            </div>
            <div class="max-h-96 overflow-y-auto" id="historyContainer">
        `;
        
        if (filteredAssessments.length === 0) {
            historyHTML += '<div class="text-center text-gray-500 py-8">No assessments found for the selected date range</div>';
        } else {
            filteredAssessments.forEach(assessment => {
                const dateStr = assessment.assessment_date; // 'YYYY-MM-DD HH:MM:SS' in Manila
                const [datePart, timePart] = dateStr.split(' ');
                const [year, month, day] = datePart.split('-');
                const [hour, minute] = timePart.split(':');
                const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
                let h = parseInt(hour, 10);
                const ampm = h >= 12 ? 'PM' : 'AM';
                h = h % 12; if (h === 0) h = 12;
                const formattedDate = `${monthNames[parseInt(month,10)-1]} ${parseInt(day,10)}, ${year} at ${String(h)}:${String(minute).padStart(2,'0')} ${ampm}`;
                
                historyHTML += `
                    <div class="history-item bg-white p-4 rounded-lg border border-gray-200 shadow-sm cursor-pointer hover:bg-blue-50 transition-colors mb-3" data-id="${assessment.id}">
                        <h3 class="font-semibold text-blue-900">Assessment from ${formattedDate}</h3>
                        <p class="text-sm text-gray-600">Total Concerns: ${assessment.total_concerns} | Primary Concerns: ${assessment.primary_concerns}</p>
                        <p class="text-sm mt-1">${assessment.summary ? assessment.summary.substring(0, 100) + (assessment.summary.length > 100 ? '...' : '') : 'No summary available'}</p>
                    </div>
                `;
            });
        }
        
        historyHTML += '</div>';
        
        // Show history in SweetAlert
        Swal.fire({
            title: 'Your Assessment History',
            html: filterHTML + historyHTML,
            width: '1000px',
            customClass: {
                popup: 'swal-wide-modal'
            },
            showCloseButton: true,
            showConfirmButton: false,
            didOpen: () => {
                // Add click event listeners to history items
                document.querySelectorAll('.history-item').forEach(item => {
                    item.addEventListener('click', function() {
                        const assessmentId = this.getAttribute('data-id');
                        viewAssessmentDetails(assessmentId);
                    });
                });
                
                // Add filter event listeners
                setupFilterEventListeners();
            }
        });
    }

    // Date filtering functions
    function filterAssessmentsByDate(assessments, dateFilter) {
        if (!dateFilter || dateFilter === 'all') {
            return assessments;
        }

        const now = new Date();
        let startDate, endDate;

        switch (dateFilter) {
            case 'this-month':
                startDate = new Date(now.getFullYear(), now.getMonth(), 1);
                endDate = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                break;
            case 'last-month':
                startDate = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                endDate = new Date(now.getFullYear(), now.getMonth(), 0);
                break;
            case 'last-3-months':
                startDate = new Date(now.getFullYear(), now.getMonth() - 3, 1);
                endDate = now;
                break;
            case 'custom':
                const startDateInput = document.getElementById('startDate');
                const endDateInput = document.getElementById('endDate');
                if (!startDateInput || !endDateInput || !startDateInput.value || !endDateInput.value) return assessments;
                startDate = new Date(startDateInput.value);
                endDate = new Date(endDateInput.value);
                endDate.setHours(23, 59, 59, 999); // Include the entire end date
                break;
            default:
                return assessments;
        }

        return assessments.filter(assessment => {
            const assessmentDate = new Date(assessment.assessment_date);
            return assessmentDate >= startDate && assessmentDate <= endDate;
        });
    }

    function getFilterText(dateFilter) {
        switch (dateFilter) {
            case 'this-month':
                return 'Showing assessments from this month';
            case 'last-month':
                return 'Showing assessments from last month';
            case 'last-3-months':
                return 'Showing assessments from the last 3 months';
            case 'custom':
                const startDate = document.getElementById('startDate');
                const endDate = document.getElementById('endDate');
                if (startDate && endDate && startDate.value && endDate.value) {
                    return `Showing assessments from ${new Date(startDate.value).toLocaleDateString()} to ${new Date(endDate.value).toLocaleDateString()}`;
                }
                return 'Custom date range';
            default:
                return '';
        }
    }

    function applyDateFilter(dateFilter) {
        const filteredAssessments = filterAssessmentsByDate(allAssessments, dateFilter);
        showFilteredHistoryModal(allAssessments, dateFilter);
    }

    function clearDateFilter() {
        const startDateInput = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');
        if (startDateInput) startDateInput.value = '';
        if (endDateInput) endDateInput.value = '';
        applyDateFilter('all');
    }

    function setupFilterEventListeners() {
        // Quick filter buttons
        document.querySelectorAll('.date-filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');
                applyDateFilter(filter);
            });
        });

        // Custom date range
        const applyCustomBtn = document.getElementById('applyCustomFilter');
        if (applyCustomBtn) {
            applyCustomBtn.addEventListener('click', function() {
                const startDate = document.getElementById('startDate');
                const endDate = document.getElementById('endDate');
                
                if (!startDate || !endDate || !startDate.value || !endDate.value) {
                    Swal.fire({
                        title: 'Invalid Date Range',
                        text: 'Please select both start and end dates',
                        icon: 'warning'
                    });
                    return;
                }

                if (new Date(startDate.value) > new Date(endDate.value)) {
                    Swal.fire({
                        title: 'Invalid Date Range',
                        text: 'Start date cannot be after end date',
                        icon: 'warning'
                    });
                    return;
                }

                applyDateFilter('custom');
            });
        }

        // Clear filter
        const clearBtn = document.getElementById('clearDateFilter');
        if (clearBtn) {
            clearBtn.addEventListener('click', clearDateFilter);
        }
    }
    
    // Function to view assessment details
    function viewAssessmentDetails(assessmentId) {
        // Show loading state
        Swal.fire({
            title: 'Loading Assessment Details',
            text: 'Please wait while we retrieve your assessment details...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });
        
        // Fetch assessment details via AJAX
        fetch('get_assessment_details.php?id=' + assessmentId)
            .then(response => response.json())
            .then(data => {
                Swal.close();
                
                if (data.error) {
                    Swal.fire({
                        title: 'Error',
                        text: data.error,
                        icon: 'error'
                    });
                    return;
                }
                
                // Format the assessment details for display
                let detailsHTML = `
                    <div class="max-h-screen overflow-y-auto p-4">
                        <div class="text-center mb-6">
                            <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="loop" delay="2000" colors="primary:#3b82f6,secondary:#10b981" style="width:80px;height:80px"></lord-icon>
                            <h2 class="text-xl font-semibold text-blue-900 mt-2">Assessment Results</h2>
                            <p class="text-gray-600 text-sm">Completed on ${(() => {
                                const dateStr = data.assessment_date;
                                const [datePart, timePart] = dateStr.split(' ');
                                const [year, month, day] = datePart.split('-');
                                const [hour, minute] = timePart.split(':');
                                
                                // Convert to 12-hour format manually
                                let hour12 = parseInt(hour);
                                const ampm = hour12 >= 12 ? 'PM' : 'AM';
                                hour12 = hour12 % 12;
                                if (hour12 === 0) hour12 = 12;
                                
                                const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                                                  'July', 'August', 'September', 'October', 'November', 'December'];
                                
                                return `${monthNames[parseInt(month) - 1]} ${parseInt(day)}, ${year}`;
                            })()}</p>
                        </div>
                        
                        <div class="col-span-full w-full mb-6 p-4 bg-blue-50 rounded-lg">
                            <h2 class="text-lg font-semibold mb-2 flex items-center">
                                <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:20px;height:20px"></lord-icon>
                                <span class="ml-2">Summary</span>
                            </h2>
                            <p class="text-md">You identified <span class="font-bold text-blue-800">${data.total_concerns}</span> concerns, with <span class="font-bold text-blue-800">${data.primary_concerns}</span> being of primary importance to you.</p>
                            <!-- Step 3 answers moved to bottom section -->
                        </div>
                        
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold mb-3 flex items-center">
                                <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:20px;height:20px"></lord-icon>
                                <span class="ml-2">Primary Concern Areas</span>
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                `;
                
                // Add top categories
                let i = 1;
                const maxScore = Math.max(...Object.values(data.category_scores));
                for (const [category, score] of Object.entries(data.top_categories)) {
                    const percentage = (score / maxScore) * 100;
                    detailsHTML += `
                        <div class="category-card bg-white p-3 rounded-lg border border-blue-200 shadow-sm">
                            <div class="flex items-center mb-2">
                                <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                    <span class="text-blue-800 font-bold text-sm">${i++}</span>
                                </div>
                                <h3 class="font-semibold text-blue-900 text-sm">${category}</h3>
                            </div>
                            <div class="progress-bar-small mb-1">
                                <div class="progress-fill-small" style="width: ${percentage}%"></div>
                            </div>
                            <p class="text-xs text-gray-600">${score} concern${score != 1 ? 's' : ''} in this area</p>
                        </div>
                    `;
                }
                
                detailsHTML += `
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold mb-3 flex items-center">
                                <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:20px;height:20px"></lord-icon>
                                <span class="ml-2">All Concern Areas</span>
                            </h2>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                `;
                
                // Add all categories with clickable drill-down to show specific items
                for (const [category, score] of Object.entries(data.category_scores)) {
                    const percentage = maxScore > 0 ? (score / maxScore) * 100 : 0;
                    const items = (data.category_selected_item_texts && data.category_selected_item_texts[category]) ? data.category_selected_item_texts[category] : [];
                    const itemsHtml = items.length ? `<ul class=\"list-disc pl-5 mt-2 text-xs text-gray-700\">${items.map(t => `<li>${t}</li>`).join('')}</ul>` : '<div class=\"text-xs text-gray-500 mt-2\">No specific items selected in this category.</div>';
                    detailsHTML += `
                        <div class=\"flex flex-col p-2 bg-white rounded border text-sm\">
                            <div class=\"flex items-center justify-between category-row\" data-category=\"${category}\">
                                <span class=\"font-medium cursor-pointer\">${category}</span>
                                <div class=\"flex items-center\">
                                    <div class=\"w-16 h-2 bg-gray-200 rounded-full mr-2\">
                                        <div class=\"h-full bg-blue-500 rounded-full\" style=\"width: ${percentage}%\"></div>
                                    </div>
                                    <span class=\"text-xs font-bold\">${score}</span>
                                </div>
                            </div>
                            <div class=\"category-items hidden\">${itemsHtml}</div>
                        </div>
                    `;
                }
                
                detailsHTML += `
                                </div>
                            </div>
                        </div>
                    </div>
                 `;
                 
                 // Add Step 3 Responses after the All Concern Areas section
                 if (data.well_rounded || data.summary) {
                     detailsHTML += `
                         <div class="w-full mb-6 p-4 bg-blue-50 rounded-lg">
                             <h2 class="text-lg font-semibold mb-2 flex items-center">
                                 <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:20px;height:20px"></lord-icon>
                                 <span class="ml-2">Step 3 Responses</span>
                             </h2>
                             ${data.well_rounded ? `
                             <div class="mb-2">
                                 <p class="text-sm font-semibold">Do you feel that the items you have marked on the list give a well-rounded picture of your concerns?</p>
                                 <p class="text-sm">${data.well_rounded === 'yes' ? 'Yes' : 'No'}</p>
                             </div>
                             ` : ''}
                             ${data.summary ? `
                             <div>
                                 <p class="text-sm font-semibold">How would you summarize your main areas of concern in your own words? Be specific.</p>
                                 <p class="text-sm">${data.summary}</p>
                             </div>
                             ` : ''}
                         </div>
                     `;
                 }
                 
                 detailsHTML += `
                     </div>
                 `;
                
                // Show assessment details in SweetAlert
                Swal.fire({
                    title: 'Assessment Details',
                    html: detailsHTML,
                    width: '900px',
                    showCloseButton: true,
                    showConfirmButton: true,
                    confirmButtonText: 'Close',
                    confirmButtonColor: '#3b82f6',
                    showDenyButton: true,
                    denyButtonText: '<i class="fas fa-download mr-2"></i>Download Assessment',
                    denyButtonColor: '#10b981',
                    didOpen: () => {
                        // Toggle drill-down on category click
                        document.querySelectorAll('.category-row').forEach(row => {
                            row.addEventListener('click', function() {
                                const container = this.parentElement.querySelector('.category-items');
                                if (container) {
                                    container.classList.toggle('hidden');
                                }
                            });
                        });
                    }
                }).then((result) => {
                    // Handle download button click
                    if (result.isDenied) {
                        downloadAssessment(assessmentId, data);
                    }
                });
            })
            .catch(error => {
                Swal.close();
                Swal.fire({
                    title: 'Error',
                    text: 'Failed to load assessment details. Please try again.',
                    icon: 'error'
                });
                console.error('Error:', error);
            });
    }

    // Function to download assessment as PDF
    function downloadAssessment(assessmentId, assessmentData) {
        // Show loading state
        Swal.fire({
            title: 'Generating PDF',
            text: 'Please wait while we generate your assessment report...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Create download URL with assessment data
        let downloadUrl = `download_assessment_report.php?id=${assessmentId}`;
        if (assessmentData.user_id && assessmentData.user_id > 0) {
            downloadUrl += `&user_id=${assessmentData.user_id}`;
        }
        
        // Open PDF in new window for printing
        const printWindow = window.open(downloadUrl, '_blank', 'width=800,height=600');
        
        // Focus the new window
        if (printWindow) {
            printWindow.focus();
        }
        
        // Close loading state
        Swal.close();
        
        // Show success message
        Swal.fire({
            title: 'PDF Ready',
            text: 'Your assessment report has opened in a new window. Use Ctrl+P (or Cmd+P on Mac) to print as PDF.',
            icon: 'success',
            timer: 3000,
            showConfirmButton: false
        });
    }
});
</script>

<!-- External JavaScript -->
<script>
   // JavaScript to toggle the sidebar visibility
   const menuBtn = document.getElementById('menu-btn');
    const sidebar = document.getElementById('sidebar');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');

    // Function to close sidebar on mobile
    const closeSidebar = () => {
        if (window.innerWidth < 1024) { // lg breakpoint
            sidebar.classList.add('-translate-x-full');
        }
    };

    // Open sidebar on hamburger click
    menuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

    // Close sidebar on close button click
    closeSidebarBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

    // Close sidebar when clicking on navigation links (especially anchor links like #contact)
    const navLinks = sidebar.querySelectorAll('nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Close sidebar on mobile after a short delay to allow smooth scroll
            setTimeout(closeSidebar, 100);
        });
    });
</script>

<!--user profile floating icon on the top right corner--->
<?php include 'userfloatingicon.php'; ?>
<?php include 'chat-bot.php'; ?>
<?php include 'footer.php'; ?>

</body>
</html>