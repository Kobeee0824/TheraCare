<?php
// Start the session
session_start();
require_once __DIR__ . '/config.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: landing.php');
    exit();
}

// Check if results exist
if (!isset($_SESSION['assessment_results'])) {
    header('Location: self_assessment.php');
    exit();
}

$results = $_SESSION['assessment_results'];

// Database connection
$servername = DB_HOST;
$db_username = DB_USERNAME;
$db_password = DB_PASSWORD;
$dbname = DB_NAME;

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Continue without database connection for history feature
    $conn = null;
}

// Function to get assessment history for the user
function getAssessmentHistory($conn, $user_id) {
    if (!$conn) return array();
    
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

// Get user_id from session and assessment history
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$assessment_history = $user_id ? getAssessmentHistory($conn, $user_id) : array();

// Close connection
if ($conn) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>TheraCare - Assessment Results</title>

    <!-- CDN Links (CSS) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <!-- Add SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        .progress-bar {
            height: 10px;
            background-color: #e5e7eb;
            border-radius: 5px;
            overflow: hidden;
        }
        .progress-fill {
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
        .swal2-popup {
            border-radius: 12px;
        }
        .swal2-html-container {
            max-height: 70vh;
            overflow-y: auto;
        }
        .category-row {
            transition: background-color 0.2s ease;
            padding: 8px;
            border-radius: 4px;
        }
        .category-row:hover {
            background-color: #f0f9ff;
        }
        .category-items {
            transition: all 0.3s ease;
            margin-top: 8px;
            padding: 8px;
            background-color: #f8fafc;
            border-radius: 4px;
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
        <main class="flex flex-col w-full p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold">Assessment Results</h1>
                <button id="historyBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded flex items-center">
                    <i class="fas fa-history mr-2"></i>View History
                </button>
            </div>
            
            <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="text-center mb-8">
                    <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="loop" delay="2000" colors="primary:#3b82f6,secondary:#10b981" style="width:100px;height:100px"></lord-icon>
                    <h2 class="text-2xl font-semibold text-blue-900 mt-4">Your Assessment is Complete!</h2>
                    <p class="text-gray-600 mt-2">Here are your results</p>
                </div>
                
                <div class="mb-8 p-6 bg-blue-50 rounded-lg">
                    <h2 class="text-xl font-semibold mb-4 flex items-center">
                        <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:24px;height:24px"></lord-icon>
                        <span class="ml-2">Summary</span>
                    </h2>
                    <p class="text-lg">You identified <span class="font-bold text-blue-800"><?php echo $results['total_concerns']; ?></span> concerns, with <span class="font-bold text-blue-800"><?php echo $results['primary_concerns']; ?></span> being of primary importance to you.</p>
                    <!-- Step 3 answers moved to bottom section -->
                </div>
                
                <div class="mb-8">
                    <h2 class="text-xl font-semibold mb-4 flex items-center">
                        <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:24px;height:24px"></lord-icon>
                        <span class="ml-2">Primary Concern Areas</span>
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <?php 
                        $i = 1;
                        $max_score = max($results['category_scores']);
                        foreach ($results['top_categories'] as $category => $score): 
                            $percentage = ($score / $max_score) * 100;
                        ?>
                        <div class="category-card bg-white p-4 rounded-lg border border-blue-200 shadow-sm">
                            <div class="flex items-center mb-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                    <span class="text-blue-800 font-bold"><?php echo $i++; ?></span>
                                </div>
                                <h3 class="font-semibold text-blue-900"><?php echo $category; ?></h3>
                            </div>
                            <div class="progress-bar mb-2">
                                <div class="progress-fill" style="width: <?php echo $percentage; ?>%"></div>
                            </div>
                            <p class="text-sm text-gray-600"><?php echo $score; ?> concern<?php echo $score != 1 ? 's' : ''; ?> in this area</p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="mb-8">
                    <h2 class="text-xl font-semibold mb-4 flex items-center">
                        <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:24px;height:24px"></lord-icon>
                        <span class="ml-2">All Concern Areas</span>
                    </h2>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php 
                            $max_score = max($results['category_scores']);
                            foreach ($results['category_scores'] as $category => $score): 
                                $percentage = $max_score > 0 ? ($score / $max_score) * 100 : 0;
                                
                                // Get selected items for this category
                                $selected_items = array();
                                if (isset($results['selected_concerns']) && is_array($results['selected_concerns'])) {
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
                                    
                                    // Assessment items text mapping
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
                                    
                                    if (isset($categories[$category])) {
                                        foreach ($categories[$category] as $item) {
                                            if (in_array($item, $results['selected_concerns'])) {
                                                $selected_items[] = $assessment_items[$item];
                                            }
                                        }
                                    }
                                }
                                
                                $itemsHtml = count($selected_items) ? '<ul class="list-disc pl-5 mt-2 text-xs text-gray-700">' . implode('', array_map(function($item) { return '<li>' . htmlspecialchars($item) . '</li>'; }, $selected_items)) . '</ul>' : '<div class="text-xs text-gray-500 mt-2">No specific items selected in this category.</div>';
                            ?>
                            <div class="flex flex-col p-3 bg-white rounded border">
                                <div class="flex items-center justify-between category-row cursor-pointer" data-category="<?php echo $category; ?>">
                                <span class="font-medium"><?php echo $category; ?></span>
                                <div class="flex items-center">
                                    <div class="w-24 h-2 bg-gray-200 rounded-full mr-2">
                                        <div class="h-full bg-blue-500 rounded-full" style="width: <?php echo $percentage; ?>%"></div>
                                    </div>
                                    <span class="text-sm font-bold"><?php echo $score; ?></span>
                                </div>
                                </div>
                                <div class="category-items hidden"><?php echo $itemsHtml; ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($results['well_rounded']) || !empty($results['summary'])): ?>
                <div class="mb-8 p-6 bg-blue-50 rounded-lg">
                    <h2 class="text-xl font-semibold mb-4 flex items-center">
                        <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:24px;height:24px"></lord-icon>
                        <span class="ml-2">Step 3 Responses</span>
                    </h2>
                    <?php if (!empty($results['well_rounded'])): ?>
                    <div class="mb-3">
                        <p class="text-sm font-semibold">Do you feel that the items you have marked on the list give a well-rounded picture of your concerns?</p>
                        <p class="text-sm"><?php echo $results['well_rounded'] === 'yes' ? 'Yes' : 'No'; ?></p>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($results['summary'])): ?>
                    <div>
                        <p class="text-sm font-semibold">How would you summarize your main areas of concern in your own words? Be specific.</p>
                        <p class="text-sm"><?php echo htmlspecialchars($results['summary']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                
                
                <div class="text-center mt-8">
                    <a href="home.php" class="bg-blue-900 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded inline-block transition duration-300">
                        <i class="fas fa-home mr-2"></i>Return to Home
                    </a>
                    <a href="appointment.php" class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-3 px-8 rounded inline-block ml-4 transition duration-300">
                        <i class="fas fa-calendar-check mr-2"></i>Schedule Appointment
                    </a>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- JavaScript for the history functionality -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // History button functionality
    const historyBtn = document.getElementById('historyBtn');
    if (historyBtn) {
        historyBtn.addEventListener('click', function() {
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
                    
                    if (data.length === 0) {
                        Swal.fire({
                            title: 'No Assessment History',
                            text: 'You have not completed any assessments yet.',
                            icon: 'info'
                        });
                        return;
                    }
                    
                    // Format the history data for display
                    let historyHTML = '<div class="max-h-96 overflow-y-auto">';
                    
                    data.forEach(assessment => {
                        const date = new Date(assessment.assessment_date);
                        const formattedDate = date.toLocaleDateString('en-US', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                        
                        historyHTML += `
                            <div class="history-item" data-id="${assessment.id}">
                                <h3 class="font-semibold text-blue-900">Assessment from ${formattedDate}</h3>
                                <p class="text-sm text-gray-600">Total Concerns: ${assessment.total_concerns} | Primary Concerns: ${assessment.primary_concerns}</p>
                                <p class="text-sm mt-1">${assessment.summary.substring(0, 100)}${assessment.summary.length > 100 ? '...' : ''}</p>
                            </div>
                        `;
                    });
                    
                    historyHTML += '</div>';
                    
                    // Show history in SweetAlert
                    Swal.fire({
                        title: 'Your Assessment History',
                        html: historyHTML,
                        width: '800px',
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
                        }
                    });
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
        });
    }
    
    // Add event listeners for category drill-down functionality
    document.querySelectorAll('.category-row').forEach(row => {
        row.addEventListener('click', function() {
            const container = this.parentElement.querySelector('.category-items');
            if (container) {
                container.classList.toggle('hidden');
            }
        });
    });
    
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
                                const dateStr = data.assessment_date; // 'YYYY-MM-DD HH:MM:SS' in Manila
                                const [datePart, timePart] = dateStr.split(' ');
                                const [year, month, day] = datePart.split('-');
                                const [hour, minute] = timePart.split(':');
                                const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
                                let h = parseInt(hour, 10);
                                const ampm = h >= 12 ? 'PM' : 'AM';
                                h = h % 12; if (h === 0) h = 12;
                                return `${monthNames[parseInt(month,10)-1]} ${parseInt(day,10)}, ${year} at ${String(h)}:${String(minute).padStart(2,'0')} ${ampm}`;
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
                
                                 // Add all categories with drill-down functionality
                 for (const [category, score] of Object.entries(data.category_scores)) {
                     const percentage = maxScore > 0 ? (score / maxScore) * 100 : 0;
                     const items = (data.category_selected_item_texts && data.category_selected_item_texts[category]) ? data.category_selected_item_texts[category] : [];
                     const itemsHtml = items.length ? `<ul class="list-disc pl-5 mt-2 text-xs text-gray-700">${items.map(t => `<li>${t}</li>`).join('')}</ul>` : '<div class="text-xs text-gray-500 mt-2">No specific items selected in this category.</div>';
                     detailsHTML += `
                         <div class="flex flex-col p-2 bg-white rounded border text-sm">
                             <div class="flex items-center justify-between category-row cursor-pointer" data-category="${category}">
                             <span class="font-medium">${category}</span>
                             <div class="flex items-center">
                                 <div class="w-16 h-2 bg-gray-200 rounded-full mr-2">
                                     <div class="h-full bg-blue-500 rounded-full" style="width: ${percentage}%"></div>
                                 </div>
                                 <span class="text-xs font-bold">${score}</span>
                             </div>
                             </div>
                             <div class="category-items hidden">${itemsHtml}</div>
                         </div>
                     `;
                 }
                 
                 detailsHTML += `
                                 </div>
                             </div>
                         </div>
                     </div>
                 `;
                 
                 // Add Step 3 Responses right after the All Concern Areas section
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
                        // Add event listeners for category drill-down functionality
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
        console.log('Downloading assessment:', assessmentId, assessmentData);
        
        // Show loading state
        Swal.fire({
            title: 'Generating PDF',
            text: 'Please wait while we generate your assessment report...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Set a timeout to prevent infinite loading
        const timeoutId = setTimeout(() => {
            Swal.close();
            Swal.fire({
                title: 'Timeout',
                text: 'PDF generation is taking longer than expected. Please try again.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        }, 30000); // 30 second timeout

        try {
            // Create download URL with assessment data
            let downloadUrl = `download_assessment_report.php?id=${assessmentId}`;
            if (assessmentData.user_id && assessmentData.user_id > 0) {
                downloadUrl += `&user_id=${assessmentData.user_id}`;
            }
            
            console.log('Download URL:', downloadUrl);
            
            // Create temporary link and trigger download
            const link = document.createElement('a');
            link.href = downloadUrl;
            link.download = `assessment_report_${assessmentId}_${new Date().toISOString().slice(0,10)}.pdf`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            // Clear timeout and close loading state
            clearTimeout(timeoutId);
            Swal.close();
            
            // Show success message
            Swal.fire({
                title: 'PDF Downloaded',
                text: 'Your assessment report has been downloaded to your device.',
                icon: 'success',
                timer: 3000,
                showConfirmButton: false
            });
            
        } catch (error) {
            console.error('Download error:', error);
            clearTimeout(timeoutId);
            Swal.close();
            Swal.fire({
                title: 'Download Failed',
                text: 'There was an error generating the PDF. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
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