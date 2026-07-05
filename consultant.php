<?php
session_start();
require_once __DIR__ . '/config.php';

// Set timezone to Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');

// Check if the consultant is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];

// Database connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set MySQL session timezone to match PHP timezone (Asia/Manila = +08:00)
$conn->query("SET time_zone = '+08:00'");

// Fetch consultant's data
$sql = "SELECT first_name, last_name, profileimage FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $profileimage);
$stmt->fetch();
$stmt->close();

// Pagination settings
$limit = 5; // Number of appointments per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch accepted appointments with pagination (sorted by most recent first)
$appointments = [];
$appt_sql = "SELECT username, first_name, last_name, datepicked, timeslot FROM appointments_tbl WHERE accepted_by = ? AND status = 'Accepted' ORDER BY datepicked DESC LIMIT ? OFFSET ?";
$appt_stmt = $conn->prepare($appt_sql);
$appt_stmt->bind_param("sii", $username, $limit, $offset);
$appt_stmt->execute();
$result = $appt_stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

// Get total number of accepted appointments for pagination
$appt_count_sql = "SELECT COUNT(*) FROM appointments_tbl WHERE accepted_by = ? AND status = 'Accepted'";
$appt_count_stmt = $conn->prepare($appt_count_sql);
$appt_count_stmt->bind_param("s", $username);
$appt_count_stmt->execute();
$appt_count_stmt->bind_result($total_appointments);
$appt_count_stmt->fetch();

// Calculate total pages
$total_pages = ceil($total_appointments / $limit);

$appt_stmt->close();
$appt_count_stmt->close();

// Mood data definitions
$moodNames = [
    1 => ['emoji' => '😠', 'name' => 'Angry', 'color' => 'bg-red-100 text-red-800', 'bar_color' => 'rgba(220, 38, 38, 0.7)'],
    2 => ['emoji' => '😰', 'name' => 'Anxious', 'color' => 'bg-orange-100 text-orange-800', 'bar_color' => 'rgba(234, 88, 12, 0.7)'],
    3 => ['emoji' => '😢', 'name' => 'Sad', 'color' => 'bg-blue-100 text-blue-800', 'bar_color' => 'rgba(29, 78, 216, 0.7)'],
    4 => ['emoji' => '😐', 'name' => 'Neutral', 'color' => 'bg-gray-100 text-gray-800', 'bar_color' => 'rgba(107, 114, 128, 0.7)'],
    5 => ['emoji' => '😊', 'name' => 'Happy', 'color' => 'bg-green-100 text-green-800', 'bar_color' => 'rgba(22, 163, 74, 0.7)']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Consultant Profile - TheraCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-trendline"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .chart-container { height: 280px; }
        .filter-btn.active { 
            background-color: #3b82f6; 
            color: white;
            box-shadow: inset 0 0 0 1px rgba(59, 130, 246, 0.5);
        }
        .mood-entry:nth-child(even) { background-color: #f8fafc; }
        .mood-entry:hover { background-color: #f1f5f9; }
        .note-preview {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        #moodAnalysisModal {
            transition: all 0.3s ease;
        }
        @media (min-width: 1024px) {
            .main-content {
                display: grid;
                grid-template-columns: 2fr 1fr;
                gap: 1.5rem;
            }
            .entries-sidebar {
                position: sticky;
                top: 1rem;
                align-self: start;
                height: calc(100vh - 2rem);
                overflow-y: auto;
            }
        }
        .date-picker-container {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .date-picker-container input {
            padding: 5px 10px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .date-picker-container button {
            padding: 5px 10px;
            background-color: #3b82f6;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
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
        .modal {
            transition: opacity 0.3s ease;
        }
        .modal.hidden {
            opacity: 0;
            pointer-events: none;
        }
        .modal:not(.hidden) {
            opacity: 1;
            pointer-events: auto;
        }
        
        /* Ensure floating elements are visible */
        .floating-username {
            position: fixed !important;
            top: 16px !important;
            right: 16px !important;
            background: linear-gradient(135deg, rgba(78, 115, 223, 0.4), rgba(30, 58, 138, 0.4)) !important;
            border-radius: 50px !important;
            padding: 12px 16px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05) !important;
            z-index: 9999 !important;
            transition: all 0.3s ease-in-out !important;
            color: white !important;
            font-weight: 500 !important;
            min-width: 100px !important;
            min-height: 40px !important;
            opacity: 0.4 !important;
            backdrop-filter: blur(3px) !important;
        }

        .floating-username:hover {
            transform: scale(1.05) !important;
            opacity: 1 !important;
            background: linear-gradient(135deg, #4e73df, #1e3a8a) !important;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3) !important;
            backdrop-filter: blur(0px) !important;
        }
        
        /* Ensure chat elements are visible */
        #chat-icon {
            z-index: 9998 !important;
        }
        
        #chat-box {
            z-index: 9999 !important;
        }
    </style>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-blue-900 text-white lg:fixed lg:top-0 lg:left-0 lg:h-screen overflow-y-auto fixed inset-y-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 z-50">  
        <div class="h-24 flex items-center justify-center border-b border-blue-800">
            <h1 class="text-4xl font-normal">
                <span class="text-cyan-400 font-bold underline-thera">Thera</span>Care
            </h1>
        </div>
        <nav class="flex flex-col mt-4 space-y-1">
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="consultant.php" onclick="window.location.href='consultant.php'; return false;">
                <lord-icon src="https://cdn.lordicon.com/wmwqvixz.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Home</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="community_blogcon.php" onclick="window.location.href='community_blogcon.php'; return false;">
                <lord-icon src="https://cdn.lordicon.com/zpxybbhl.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Community Blog</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="central_request_table.php" onclick="window.location.href='central_request_table.php'; return false;">
                <lord-icon src="https://cdn.lordicon.com/xljvqlng.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span class="relative">Consultation Requests
                    <span id="consultationBadge" class="hidden absolute -top-1 -right-3 bg-red-500 text-white text-xs font-bold rounded-full h-5 min-w-[20px] flex items-center justify-center px-1.5">0</span>
                </span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="students.php" onclick="window.location.href='students.php'; return false;">
                <lord-icon src="https://cdn.lordicon.com/ajyyzcwv.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Students List</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="learningmaterialsgc.php" onclick="window.location.href='learningmaterialsgc.php'; return false;">
                <lord-icon src="https://cdn.lordicon.com/omiqopzf.json" trigger="morph" state="morph-book" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Learning Materials</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="consultant.php" onclick="window.location.href='consultant.php'; return false;">
                <lord-icon src="https://cdn.lordicon.com/hrjifpbq.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Profile</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="logout.php" onclick="window.location.href='logout.php'; return false;">
                <lord-icon src="https://cdn.lordicon.com/gwvmctbb.json" trigger="hover" stroke="bold" colors="primary:#ffffff,secondary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Logout</span>
            </a>
        </nav>
        <button id="closeSidebarBtn" class="lg:hidden absolute top-0 right-0 p-4 text-white">
            <i class="fas fa-times"></i>
        </button>
    </aside>

    <!-- Main content -->
    <div class="flex-1 w-full lg:pl-64">

        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40">
            <i class="fas fa-arrow-right"></i>
        </button>

        <main class="flex flex-col w-full p-6">
            <h2 class="text-2xl font-bold mb-4">Consultant Profile</h2>

            <section class="bg-white rounded-xl shadow-md overflow-hidden p-6 flex flex-col space-y-4">
                <div class="flex items-center space-x-6">
                    <!-- Profile picture replaced with initials -->
                    <div class="w-32 h-32 rounded-full border-4 border-blue-900 bg-blue-600 flex items-center justify-center">
                        <span class="text-white text-4xl font-semibold">
                            <?php 
                            $initials = '';
                            if (!empty($first_name)) $initials .= substr($first_name, 0, 1);
                            if (!empty($last_name)) $initials .= substr($last_name, 0, 1);
                            echo htmlspecialchars($initials); 
                            ?>
                        </span>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-blue-900"><?php echo htmlspecialchars($first_name . ' ' . $last_name); ?></h3>
                        <p class="text-sm text-blue-600">Consultant ID: <?php echo htmlspecialchars($username); ?></p>
                    </div>
                </div>

                <div class="mt-6">
                    <button id="editProfileBtn" class="bg-blue-900 text-white text-sm font-semibold py-2 px-4 rounded-md hover:bg-blue-800 transition">Change Password</button>
                </div>
            </section>

            <!-- Accepted Appointments Section as a Separate Card with Pagination -->
            <section class="bg-white rounded-xl shadow-md overflow-hidden p-6 mt-6">
                <h4 class="text-lg font-semibold text-blue-900 mb-4">Accepted Appointments</h4>
                <?php if (count($appointments) > 0): ?>
                    <ul class="space-y-2 text-sm text-blue-700">
                        <?php foreach ($appointments as $appt): ?>
                            <li class="bg-blue-100 border-l-4 border-blue-400 p-3 rounded shadow">
                                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                                    <div class="cursor-pointer appointment-item flex-1" 
                                         data-name="<?php echo htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']); ?>"
                                         data-date="<?php echo htmlspecialchars($appt['datepicked']); ?>"
                                         data-time="<?php echo htmlspecialchars($appt['timeslot']); ?>">
                                        <div class="font-semibold text-blue-900"><?php echo htmlspecialchars($appt['first_name']) . ' ' . htmlspecialchars($appt['last_name']); ?></div>
                                        <div class="text-gray-600 text-xs sm:text-sm"><?php echo htmlspecialchars($appt['datepicked']); ?> @ <?php echo htmlspecialchars($appt['timeslot']); ?></div>
                                        <span class="text-xs text-green-700 font-medium">(Accepted)</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row gap-2 sm:space-x-2 w-full sm:w-auto">
                                        <button class="mood-tracking-btn bg-blue-600 text-white text-xs font-semibold py-2 px-3 rounded hover:bg-blue-500 transition w-full sm:w-auto" 
                                                data-username="<?php echo htmlspecialchars($appt['username']); ?>"
                                                data-name="<?php echo htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']); ?>">
                                            Mood Tracking
                                        </button>
                                        <button class="self-assessment-btn bg-purple-600 text-white text-xs font-semibold py-2 px-3 rounded hover:bg-purple-500 transition w-full sm:w-auto"
                                                data-username="<?php echo htmlspecialchars($appt['username']); ?>"
                                                data-name="<?php echo htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']); ?>">
                                            Self Assessment
                                        </button>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-sm text-gray-500">No accepted appointments yet.</p>
                <?php endif; ?>

                <!-- Pagination Controls Styled as Buttons -->
                <div class="mt-4 flex justify-center space-x-4">
                    <a href="?page=1" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-500 <?php echo $page == 1 ? 'cursor-not-allowed opacity-50' : ''; ?>" onclick="<?php echo $page == 1 ? 'return false;' : ''; ?>">First</a>
                    <a href="?page=<?php echo max($page - 1, 1); ?>" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-500 <?php echo $page == 1 ? 'cursor-not-allowed opacity-50' : ''; ?>" onclick="<?php echo $page == 1 ? 'return false;' : ''; ?>">Previous</a>
                    <a href="?page=<?php echo min($page + 1, $total_pages); ?>" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-500 <?php echo $page == $total_pages || $total_pages == 0 ? 'cursor-not-allowed opacity-50' : ''; ?>" onclick="<?php echo $page == $total_pages || $total_pages == 0 ? 'return false;' : ''; ?>">Next</a>
                    <a href="?page=<?php echo $total_pages; ?>" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-500 <?php echo $page == $total_pages || $total_pages == 0 ? 'cursor-not-allowed opacity-50' : ''; ?>" onclick="<?php echo $page == $total_pages || $total_pages == 0 ? 'return false;' : ''; ?>">Last</a>
                </div>
            </section>
        </main>
    </div>
</div>

<!-- Mood Analysis Modal -->
<div id="moodAnalysisModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-6xl max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="flex justify-between items-center border-b p-4">
            <h3 class="text-xl font-bold text-blue-900" id="modalStudentName">Student Mood Analysis</h3>
            <div class="flex items-center gap-3">
                <button id="downloadMoodReportModal" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors text-sm hidden">
                    <i class="fas fa-download"></i> Download Report
                </button>
                <button id="closeMoodModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <!-- Modal Content -->
        <div class="p-4">
            <!-- Filters -->
            <div class="flex justify-between items-center mb-4">
                <div class="text-lg text-blue-700" id="modalDateRange">Last 7 Days</div>
                <div class="flex flex-wrap gap-2">
                    <button class="filter-btn px-3 py-1 rounded-lg bg-blue-600 text-white text-sm" data-filter="today">Today</button>
                    <button class="filter-btn px-3 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-sm" data-filter="week">Last 7 Days</button>
                    <button class="filter-btn px-3 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-sm" data-filter="month">Last 30 Days</button>
                    <button class="filter-btn px-3 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-sm" data-filter="year">Last 12 Months</button>
                    <div class="date-picker-container">
                        <input type="text" id="datePicker" class="date-input" placeholder="Select a date">
                        <button id="applyDate">Apply</button>
                    </div>
                </div>
            </div>
            
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                    <div class="text-sm text-gray-500">Total Entries</div>
                    <div class="text-2xl font-bold text-blue-600" id="totalEntries">0</div>
                </div>
                <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                    <div class="text-sm text-gray-500">Average Mood</div>
                    <div class="text-2xl font-bold text-blue-600"><span id="avgMoodEmoji">-</span> <span id="avgMoodValue">0</span></div>
                </div>
                <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                    <div class="text-sm text-gray-500">Most Frequent</div>
                    <div class="text-2xl font-bold text-blue-600"><span id="frequentMoodEmoji">-</span> <span id="frequentMoodPercent">0%</span></div>
                </div>
                <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                    <div class="text-sm text-gray-500">Positivity</div>
                    <div class="text-2xl font-bold text-blue-600" id="positivityRatio">0%</div>
                </div>
            </div>
            
            <!-- Insights -->
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-6" id="insightsContainer">
                <div class="text-center text-gray-500 py-4">Loading insights...</div>
            </div>
            
            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                    <h4 class="font-semibold mb-3 text-blue-800 flex items-center gap-2">
                        <i class="fas fa-chart-line text-blue-500"></i> Mood Trend Over Time
                        <span class="text-sm font-normal text-gray-500">(Higher is better)</span>
                    </h4>
                    <div class="chart-container">
                        <canvas id="modalTrendChart"></canvas>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                    <h4 class="font-semibold mb-3 text-blue-800 flex items-center gap-2">
                        <i class="fas fa-chart-pie text-green-500"></i> Mood Distribution
                    </h4>
                    <div class="chart-container">
                        <canvas id="modalDistChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Recent Entries -->
            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                <div class="flex justify-between items-center mb-3">
                    <h4 class="font-semibold text-lg text-blue-800 flex items-center gap-2">
                        <i class="fas fa-history text-purple-500"></i> Recent Mood Entries
                    </h4>
                    <span class="text-sm text-gray-500" id="totalEntriesLabel">0 total</span>
                </div>
                <div class="border rounded-lg overflow-hidden max-h-[400px] overflow-y-auto" id="recentEntries">
                    <div class="text-center text-gray-500 py-4">No mood entries found</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Self Assessment Modal (History Only) -->
<div id="selfAssessmentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-6xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b p-4">
            <h3 class="text-xl font-bold text-blue-900" id="modalAssessmentStudentName">Student Self Assessment</h3>
            <button id="closeAssessmentModal" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times"></i></button>
        </div>
        <div class="p-4 space-y-6">
            <!-- Date Filter Section -->
            <div class="bg-gray-50 p-4 rounded-lg border">
                <h4 class="font-semibold mb-4 flex items-center">
                    <i class="fas fa-filter text-blue-600 mr-2"></i>
                    Filter by Date
                </h4>
                <div class="space-y-4">
                    <!-- Quick Filter Buttons -->
                    <div class="flex flex-wrap gap-2">
                        <button class="date-filter-btn px-4 py-2 rounded text-sm font-medium transition-colors bg-blue-600 text-white" data-filter="all">All Time</button>
                        <button class="date-filter-btn px-4 py-2 rounded text-sm font-medium transition-colors bg-gray-100 hover:bg-gray-200 text-gray-700" data-filter="this-month">This Month</button>
                        <button class="date-filter-btn px-4 py-2 rounded text-sm font-medium transition-colors bg-gray-100 hover:bg-gray-200 text-gray-700" data-filter="last-month">Last Month</button>
                        <button class="date-filter-btn px-4 py-2 rounded text-sm font-medium transition-colors bg-gray-100 hover:bg-gray-200 text-gray-700" data-filter="last-3-months">Last 3 Months</button>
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
                <div id="activeFilterDisplay" class="mt-3 text-sm text-gray-600 hidden">
                    <i class="fas fa-info-circle mr-1"></i>
                    <span id="activeFilterText"></span>
                </div>
            </div>

            <!-- Assessment History -->
            <div class="bg-white p-4 rounded-lg border">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="font-semibold">Assessment History</h4>
                    <div id="assessmentCount" class="text-sm text-gray-500">
                        <!-- Count will be updated here -->
                    </div>
                </div>
                <div id="assessmentHistory">
                    <div class="text-center text-gray-500 py-4">Loading history...</div>
                </div>
            </div>
            
            <!-- Close button -->
            <div class="flex justify-center pt-4">
                <button id="closeAssessmentBtn" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Assessment Modal -->
<div id="detailedAssessmentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-6xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b p-4">
            <h3 class="text-xl font-bold text-blue-900" id="detailedModalTitle">Assessment Details</h3>
            <button id="closeDetailedModal" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="p-4" id="detailedAssessmentContent">
            <!-- Content will be dynamically inserted here -->
        </div>
    </div>
</div>

<!-- Note Modal -->
<div id="noteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 max-h-[80vh] overflow-y-auto">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 id="modalMood" class="text-xl font-bold"></h3>
                <p id="modalTime" class="text-sm text-gray-500"></p>
            </div>
            <button id="closeNoteModal" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <p id="modalNote" class="whitespace-pre-line"></p>
    </div>
</div>

<!-- Change Password Modal -->
<div id="editProfileModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="text-xl font-bold text-blue-900">Change Password</h3>
            <button id="closeEditProfileModal" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="update_password.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-blue-700">Current Password</label>
                <div class="relative">
                    <input type="password" name="current_password" required class="w-full border border-gray-300 rounded-md p-2 pr-10 password-input focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <button type="button" class="absolute inset-y-0 right-0 px-3 text-gray-500 toggle-visibility" aria-label="Show password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-blue-700">New Password</label>
                <div class="relative">
                    <input type="password" name="new_password" required pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$" title="At least 8 characters, with uppercase, lowercase, and a digit" class="w-full border border-gray-300 rounded-md p-2 pr-10 password-input focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="new_password_consultant">
                    <button type="button" class="absolute inset-y-0 right-0 px-3 text-gray-500 toggle-visibility" aria-label="Show password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-1">Must be 8+ characters and include uppercase, lowercase, and a number.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-blue-700">Confirm New Password</label>
                <div class="relative">
                    <input type="password" name="confirm_password" required class="w-full border border-gray-300 rounded-md p-2 pr-10 password-input focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="confirm_password_consultant">
                    <button type="button" class="absolute inset-y-0 right-0 px-3 text-gray-500 toggle-visibility" aria-label="Show password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-1" id="matchHintConsultant"></p>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" id="cancelEditProfile" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400 transition">Cancel</button>
                <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-800 transition">Update Password</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Mood data definitions
    const moodNames = {
        1: { emoji: '😠', name: 'Angry', color: 'bg-red-100 text-red-800', bar_color: 'rgba(220, 38, 38, 0.7)' },
        2: { emoji: '😰', name: 'Anxious', color: 'bg-orange-100 text-orange-800', bar_color: 'rgba(234, 88, 12, 0.7)' },
        3: { emoji: '😢', name: 'Sad', color: 'bg-blue-100 text-blue-800', bar_color: 'rgba(29, 78, 216, 0.7)' },
        4: { emoji: '😐', name: 'Neutral', color: 'bg-gray-100 text-gray-800', bar_color: 'rgba(107, 114, 128, 0.7)' },
        5: { emoji: '😊', name: 'Happy', color: 'bg-green-100 text-green-800', bar_color: 'rgba(22, 163, 74, 0.7)' }
    };

    // Initialize date picker (single date selection)
    const datePicker = flatpickr("#datePicker", {
        dateFormat: "Y-m-d",
        maxDate: "today",
        allowInput: true
    });

    // Self Assessment button functionality - History Only
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.self-assessment-btn').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                console.log('Self assessment button clicked!');
                e.preventDefault();
                e.stopPropagation();
                const username = btn.getAttribute('data-username');
                const studentName = btn.getAttribute('data-name');
                
                console.log('Username:', username);
                console.log('Student name:', studentName);
                
                // Show the modal
                const modal = document.getElementById('selfAssessmentModal');
                modal.classList.remove('hidden');
                document.getElementById('modalAssessmentStudentName').textContent = `${studentName}'s Self Assessment`;
                
                // Reset filter to "All Time" when opening modal
                document.getElementById('startDate').value = '';
                document.getElementById('endDate').value = '';
                document.getElementById('activeFilterDisplay').classList.add('hidden');
                
                // Reset button states
                document.querySelectorAll('.date-filter-btn').forEach(btn => {
                    btn.classList.remove('bg-blue-600', 'text-white');
                    btn.classList.add('bg-gray-100', 'hover:bg-gray-200', 'text-gray-700');
                });
                document.querySelector('[data-filter="all"]').classList.remove('bg-gray-100', 'hover:bg-gray-200', 'text-gray-700');
                document.querySelector('[data-filter="all"]').classList.add('bg-blue-600', 'text-white');
                
                // Directly fetch assessment history only
                fetchAssessmentHistory(username, 'all');
            });
        });
    });

    // Close assessment modal
    document.getElementById('closeAssessmentModal').addEventListener('click', () => {
        document.getElementById('selfAssessmentModal').classList.add('hidden');
    });
    
    document.getElementById('closeAssessmentBtn').addEventListener('click', () => {
        document.getElementById('selfAssessmentModal').classList.add('hidden');
    });
    
    const closeAssessmentErrorBtn = document.getElementById('closeAssessmentErrorBtn');
    if (closeAssessmentErrorBtn) {
        closeAssessmentErrorBtn.addEventListener('click', () => {
            document.getElementById('selfAssessmentModal').classList.add('hidden');
        });
    }

    // Close detailed assessment modal
    document.getElementById('closeDetailedModal').addEventListener('click', () => {
        document.getElementById('detailedAssessmentModal').classList.add('hidden');
    });

    // Remove updateAssessmentModal; no longer used for history-only view

    // Store current username and all assessments for filtering
    let currentUsername = null;
    let allAssessments = [];

    // Function to fetch assessment history
    async function fetchAssessmentHistory(username, dateFilter = null) {
        try {
            currentUsername = username;
            const response = await fetch(`fetch_assessment_history.php?username=${username}`);
            if (!response.ok) {
                throw new Error('Failed to fetch assessment history');
            }
            
            const historyData = await response.json();
            console.log('Assessment history data:', historyData); // Log the full response
            allAssessments = historyData.assessments || [];
            
            // Apply date filter if provided
            let filteredAssessments = allAssessments;
            if (dateFilter) {
                filteredAssessments = filterAssessmentsByDate(allAssessments, dateFilter);
            }
            
            updateAssessmentHistory(filteredAssessments);
            updateActiveFilterDisplay(dateFilter);
        } catch (error) {
            console.error('Error fetching assessment history:', error);
            document.getElementById('assessmentHistory').innerHTML = '<div class="text-center text-gray-500 py-4">Error loading assessment history</div>';
        }
    }

    // Function to update assessment history display
    function updateAssessmentHistory(assessments) {
        const historyContainer = document.getElementById('assessmentHistory');
        const countElement = document.getElementById('assessmentCount');
        
        // Update count display
        if (countElement) {
            const totalCount = allAssessments.length;
            const filteredCount = assessments.length;
            if (filteredCount === totalCount) {
                countElement.textContent = `${totalCount} assessment${totalCount !== 1 ? 's' : ''}`;
            } else {
                countElement.textContent = `${filteredCount} of ${totalCount} assessment${totalCount !== 1 ? 's' : ''}`;
            }
        }
        
        if (!assessments || assessments.length === 0) {
            historyContainer.innerHTML = '<div class="text-center text-gray-500 py-4">No assessments found for the selected date range</div>';
            return;
        }
        
        let historyHTML = '<div class="space-y-2">';
        
        assessments.forEach((assessment, index) => {
            // Ensure user_id is present for drill-down
            if (!assessment.user_id && assessment.username) {
                assessment.user_id = assessment.username;
            }
            const dateStr = assessment.assessment_date; // 'YYYY-MM-DD HH:MM:SS' in Manila
            const [datePart, timePart] = dateStr.split(' ');
            const [year, month, day] = datePart.split('-');
            const [hour, minute] = timePart.split(':');
            const monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            let h = parseInt(hour, 10);
            const ampm = h >= 12 ? 'PM' : 'AM';
            h = h % 12; if (h === 0) h = 12;
            const formattedDate = `${monthNames[parseInt(month,10)-1]} ${parseInt(day,10)}, ${year} at ${String(h)}:${String(minute).padStart(2,'0')} ${ampm}`;
            
            // Get top category for this assessment
            const topCategory = Object.entries(assessment.top_categories)
                .sort(([,a], [,b]) => b - a)
                .slice(0, 1)
                .map(([category, score]) => `${category} (${score})`)
                .join(', ');
            
            historyHTML += `
                <div class="assessment-history-item bg-white p-3 rounded-lg border border-gray-200 shadow-sm cursor-pointer hover:bg-blue-50 transition-colors" 
                     data-assessment='${JSON.stringify(assessment)}'>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-800 font-bold text-sm">${assessments.length - index}</span>
                            </div>
                            <div>
                                <div class="font-medium text-blue-900">Assessment #${assessments.length - index}</div>
                                <div class="text-sm text-gray-500">${formattedDate}</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 text-sm">
                            <div class="text-center">
                                <div class="font-bold text-blue-600">${assessment.total_concerns}</div>
                                <div class="text-gray-500">Concerns</div>
                            </div>
                            <div class="text-center">
                                <div class="font-bold text-blue-600">${assessment.primary_concerns}</div>
                                <div class="text-gray-500">Primary</div>
                            </div>
                            <div class="text-blue-600">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </div>
                    </div>
                    ${topCategory ? `
                    <div class="mt-2 text-sm text-gray-600">
                        <span class="font-medium">Top Area:</span> ${topCategory}
                    </div>
                    ` : ''}
                </div>
            `;
        });
        
        historyHTML += '</div>';
        historyContainer.innerHTML = historyHTML;
        
        // Add click event listeners to history items
        document.querySelectorAll('.assessment-history-item').forEach(item => {
            item.addEventListener('click', function() {
                const assessmentData = JSON.parse(this.getAttribute('data-assessment'));
                showDetailedAssessment(assessmentData);
            });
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

    function updateActiveFilterDisplay(dateFilter) {
        const display = document.getElementById('activeFilterDisplay');
        const text = document.getElementById('activeFilterText');
        
        if (!dateFilter || dateFilter === 'all') {
            display.classList.add('hidden');
            return;
        }

        let filterText = '';
        switch (dateFilter) {
            case 'this-month':
                filterText = 'Showing assessments from this month';
                break;
            case 'last-month':
                filterText = 'Showing assessments from last month';
                break;
            case 'last-3-months':
                filterText = 'Showing assessments from the last 3 months';
                break;
            case 'custom':
                const startDate = document.getElementById('startDate');
                const endDate = document.getElementById('endDate');
                if (startDate && endDate && startDate.value && endDate.value) {
                    filterText = `Showing assessments from ${new Date(startDate.value).toLocaleDateString()} to ${new Date(endDate.value).toLocaleDateString()}`;
                }
                break;
        }

        text.textContent = filterText;
        display.classList.remove('hidden');
    }

    function applyDateFilter(dateFilter) {
        if (!currentUsername) return;
        
        const filteredAssessments = filterAssessmentsByDate(allAssessments, dateFilter);
        updateAssessmentHistory(filteredAssessments);
        updateActiveFilterDisplay(dateFilter);
        
        // Update button states
        document.querySelectorAll('.date-filter-btn').forEach(btn => {
            btn.classList.remove('bg-blue-600', 'text-white');
            btn.classList.add('bg-gray-100', 'hover:bg-gray-200', 'text-gray-700');
        });
        
        const activeBtn = document.querySelector(`[data-filter="${dateFilter}"]`);
        if (activeBtn) {
            activeBtn.classList.remove('bg-gray-100', 'hover:bg-gray-200', 'text-gray-700');
            activeBtn.classList.add('bg-blue-600', 'text-white');
        }
    }

    function clearDateFilter() {
        document.getElementById('startDate').value = '';
        document.getElementById('endDate').value = '';
        applyDateFilter('all');
    }

    // Event listeners for date filtering
    document.addEventListener('DOMContentLoaded', function() {
        // Quick filter buttons
        document.querySelectorAll('.date-filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');
                applyDateFilter(filter);
            });
        });

        // Custom date range
        document.getElementById('applyCustomFilter').addEventListener('click', function() {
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

        // Clear filter
        document.getElementById('clearDateFilter').addEventListener('click', clearDateFilter);
    });

    // Function to show detailed assessment modal
    async function showDetailedAssessment(assessment) {
        console.log('showDetailedAssessment called with:', assessment);
        
        try {
            // Fetch detailed assessment data including category items
            const response = await fetch(`get_assessment_details.php?id=${assessment.id}&user_id=${assessment.user_id}`);
            if (!response.ok) {
                throw new Error('Failed to fetch detailed assessment data');
            }
            
            const detailedData = await response.json();
            console.log('Detailed assessment data:', detailedData);
            
            // Merge the detailed data with the assessment data
            assessment = detailedData; // Use only the detailed data which contains everything we need
        } catch (error) {
            console.error('Error fetching detailed assessment data:', error);
        }
        
        const dateStr2 = assessment.assessment_date; // 'YYYY-MM-DD HH:MM:SS' in Manila
        const [datePart2, timePart2] = dateStr2.split(' ');
        const [year2, month2, day2] = datePart2.split('-');
        const [hour2, minute2] = timePart2.split(':');
        const monthNames2 = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        let h2 = parseInt(hour2, 10);
        const ampm2 = h2 >= 12 ? 'PM' : 'AM';
        h2 = h2 % 12; if (h2 === 0) h2 = 12;
        const formattedDate = `${monthNames2[parseInt(month2,10)-1]} ${parseInt(day2,10)}, ${year2} at ${String(h2)}:${String(minute2).padStart(2,'0')} ${ampm2}`;
        
        // Get top 3 categories
        const topCategories = Object.entries(assessment.top_categories)
            .sort(([,a], [,b]) => b - a)
            .slice(0, 3);
        
        console.log('Top categories:', topCategories);
        
        const detailedContent = `
            <!-- Summary Section -->
            <div class="mb-8 p-6 bg-blue-50 rounded-lg">
                <h2 class="text-xl font-semibold mb-4 flex items-center">
                    <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:24px;height:24px"></lord-icon>
                    <span class="ml-2">Assessment Summary</span>
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-lg">This assessment was completed on <span class="font-bold text-blue-800">${formattedDate}</span></p>
                        <p class="text-lg mt-2">You identified <span class="font-bold text-blue-800">${assessment.total_concerns}</span> concerns, with <span class="font-bold text-blue-800">${assessment.primary_concerns}</span> being of primary importance.</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg">
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div>
                                <div class="text-2xl font-bold text-blue-600">${assessment.total_concerns}</div>
                                <div class="text-sm text-gray-500">Total Concerns</div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-blue-600">${assessment.primary_concerns}</div>
                                <div class="text-sm text-gray-500">Primary</div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-blue-600">${assessment.well_rounded === 'yes' ? 'Yes' : 'No'}</div>
                                <div class="text-sm text-gray-500">Well Rounded</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Top Concern Areas -->
            <div class="mb-8">
                <h2 class="text-xl font-semibold mb-4 flex items-center">
                    <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:24px;height:24px"></lord-icon>
                    <span class="ml-2">Top Concern Areas</span>
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    ${topCategories.map(([category, score], index) => {
                        const percentage = Math.max(...topCategories.map(([,s]) => s)) > 0 ? (score / Math.max(...topCategories.map(([,s]) => s))) * 100 : 0;
                        return `
                            <div class="category-card bg-white p-4 rounded-lg border border-blue-200 shadow-sm">
                                <div class="flex items-center mb-3">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                        <span class="text-blue-800 font-bold">${index + 1}</span>
                                    </div>
                                    <h3 class="font-semibold text-blue-900">${category}</h3>
                                </div>
                                <div class="progress-bar mb-2">
                                    <div class="progress-fill" style="width: ${percentage}%"></div>
                                </div>
                                <p class="text-sm text-gray-600">${score} concern${score != 1 ? 's' : ''} in this area</p>
                            </div>
                        `;
                    }).join('')}
                </div>
            </div>
            
            <!-- All Concern Areas -->
            <div class="mb-8">
                <h2 class="text-xl font-semibold mb-4 flex items-center">
                    <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:24px;height:24px"></lord-icon>
                    <span class="ml-2">All Concern Areas</span>
                </h2>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        ${Object.entries(assessment.category_scores).map(([category, score]) => {
                            const maxScore = Math.max(...Object.values(assessment.category_scores));
                            const percentage = maxScore > 0 ? (score / maxScore) * 100 : 0;
                            
                            const items = (assessment.category_selected_item_texts && assessment.category_selected_item_texts[category]) ? assessment.category_selected_item_texts[category] : [];
                            const itemsHtml = (Array.isArray(items) && items.length > 0)
                                ? `<ul class="list-disc pl-5 mt-2 text-xs text-gray-700">${items.map(t => `<li>${t}</li>`).join('')}</ul>`
                                : '<div class="text-xs text-gray-500 mt-2">No specific items selected in this category.</div>';
                            
                            return `
                                <div class="flex flex-col p-3 bg-white rounded border">
                                    <div class="flex items-center justify-between category-row cursor-pointer" data-category="${category}">
                                        <span class="font-medium">${category}</span>
                                        <div class="flex items-center">
                                            <div class="w-24 h-2 bg-gray-200 rounded-full mr-2">
                                                <div class="h-full bg-blue-500 rounded-full" style="width: ${percentage}%"></div>
                                            </div>
                                            <span class="text-sm font-bold">${score}</span>
                                        </div>
                                    </div>
                                    <div class="category-items hidden">${itemsHtml}</div>
                                </div>
                            `;
                        }).join('')}
                    </div>
                </div>
            </div>
            
            ${(assessment.well_rounded || assessment.summary) ? `
            <!-- Step 3 Responses at Bottom -->
            <div class="mb-6 sm:mb-8">
                <h2 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4 flex items-center">
                    <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:20px;height:20px;sm:width:24px;sm:height:24px"></lord-icon>
                    <span class="ml-2">Step 3 Responses</span>
                </h2>
                <div class="bg-gray-50 p-3 sm:p-4 rounded-lg border space-y-3">
                    ${assessment.well_rounded ? `
                    <div>
                        <p class="text-xs sm:text-sm font-semibold">Do you feel that the items you have marked on the list give a well-rounded picture of your concerns?</p>
                        <p class="text-xs sm:text-sm">${assessment.well_rounded === 'yes' ? 'Yes' : 'No'}</p>
                    </div>
                    ` : ''}
                    ${assessment.summary ? `
                    <div>
                        <p class="text-xs sm:text-sm font-semibold">How would you summarize your main areas of concern in your own words? Be specific.</p>
                        <p class="text-xs sm:text-sm text-gray-700">${assessment.summary}</p>
                    </div>
                    ` : ''}
                </div>
            </div>
            ` : ''}
            
            <div class="text-center mt-6 sm:mt-8 space-y-3 sm:space-y-0 sm:space-x-4">
                <button id="downloadAssessmentBtn" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 sm:py-3 px-6 sm:px-8 rounded inline-block transition duration-300 text-sm sm:text-base w-full sm:w-auto">
                    <i class="fas fa-download mr-2"></i>Download Assessment
                </button>
                <button id="closeDetailedBtn" class="bg-blue-900 hover:bg-blue-800 text-white font-bold py-2 sm:py-3 px-6 sm:px-8 rounded inline-block transition duration-300 text-sm sm:text-base w-full sm:w-auto">
                    <i class="fas fa-times mr-2"></i>Close
                </button>
            </div>
        `;
        
        console.log('Setting detailed content...');
        document.getElementById('detailedAssessmentContent').innerHTML = detailedContent;
        console.log('Showing detailed modal...');
        document.getElementById('detailedAssessmentModal').classList.remove('hidden');
        
        // Add event listener to close button
        document.getElementById('closeDetailedBtn').addEventListener('click', () => {
            document.getElementById('detailedAssessmentModal').classList.add('hidden');
        });
        
        // Add event listener to download button
        document.getElementById('downloadAssessmentBtn').addEventListener('click', () => {
            downloadAssessment(assessment.id, assessment);
        });
        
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

    // Recommendations generation removed; no personalized recommendations are displayed in consultant view

    // Mood Tracking button functionality
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.mood-tracking-btn').forEach(btn => {
            btn.addEventListener('click', async function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const username = this.getAttribute('data-username');
                const studentName = this.getAttribute('data-name');
                
                document.getElementById('modalStudentName').textContent = `${studentName}'s Mood Analysis`;
                document.getElementById('moodAnalysisModal').classList.remove('hidden');
                // Hide download button initially until data is loaded
                const downloadBtn = document.getElementById('downloadMoodReportModal');
                if (downloadBtn) {
                    downloadBtn.classList.add('hidden');
                }
                // Mark this button as active for subsequent filter/date actions
                document.querySelectorAll('.mood-tracking-btn').forEach(b=>b.classList.remove('active'));
                this.classList.add('active');
                const spinner = document.getElementById('loadingSpinner');
                if (spinner) { spinner.classList.remove('hidden'); }
                
                try {
                    const response = await fetch(`fetch_mood_data.php?username=${encodeURIComponent(username)}&filter=week`);
                    if (!response.ok) {
                        const text = await response.text();
                        throw new Error(text || `HTTP ${response.status}`);
                    }
                    const data = await response.json();

                    updateMoodAnalysisModal(data, 'week', studentName);

                    // Set active filter button
                    document.querySelectorAll('#moodAnalysisModal .filter-btn').forEach(filterBtn => {
                        if (filterBtn.getAttribute('data-filter') === 'week') {
                            filterBtn.classList.add('bg-blue-600', 'text-white');
                            filterBtn.classList.remove('bg-gray-100', 'hover:bg-gray-200', 'text-gray-800');
                        } else {
                            filterBtn.classList.remove('bg-blue-600', 'text-white');
                            filterBtn.classList.add('bg-gray-100', 'hover:bg-gray-200', 'text-gray-800');
                        }
                    });
                } catch (error) {
                    console.error('Error fetching mood data:', error);
                    document.getElementById('recentEntries').innerHTML = 
                        `<div class="text-center text-red-500 py-4">Error loading mood data: ${error.message}</div>`;
                } finally {
                    const spinner = document.getElementById('loadingSpinner');
                    if (spinner) { spinner.classList.add('hidden'); }
                }
            });
        });
    });
       

    // Close modal
    document.getElementById('closeMoodModal').addEventListener('click', () => {
        document.getElementById('moodAnalysisModal').classList.add('hidden');
        // Remove active class from all buttons
        document.querySelectorAll('.mood-tracking-btn').forEach(btn => {
            btn.classList.remove('active');
        });
    });

    // Download mood report from modal
    document.getElementById('downloadMoodReportModal').addEventListener('click', function() {
        const activeButton = document.querySelector('.mood-tracking-btn.active');
        if (!activeButton) {
            Swal.fire({
                title: 'No Student Selected',
                text: 'Please select a student first to download their mood report.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        const username = activeButton.getAttribute('data-username');
        const studentName = activeButton.getAttribute('data-name');
        
        // Show loading state
        const downloadBtn = this;
        const originalText = downloadBtn.innerHTML;
        downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDF...';
        downloadBtn.disabled = true;
        
        // Get current filter from modal
        const activeFilter = document.querySelector('#moodAnalysisModal .filter-btn.bg-blue-600');
        const filter = activeFilter ? activeFilter.getAttribute('data-filter') : 'week';
        
        // Build download URL
        let downloadUrl = `download_mood_report.php?username=${encodeURIComponent(username)}&filter=${filter}`;
        
        // Add date parameter if custom date is selected
        const datePicker = document.getElementById('datePicker');
        if (datePicker && datePicker.value) {
            downloadUrl += `&date=${datePicker.value}`;
        }
        
        // Create temporary link and trigger download
        const link = document.createElement('a');
        link.href = downloadUrl;
        link.download = `mood_report_${username}_${new Date().toISOString().slice(0,10)}.pdf`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Reset button state
        setTimeout(() => {
            downloadBtn.innerHTML = originalText;
            downloadBtn.disabled = false;
        }, 2000);
    });

    // Filter buttons in modal
    document.querySelectorAll('#moodAnalysisModal .filter-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const filter = this.getAttribute('data-filter');
            const studentName = document.getElementById('modalStudentName').textContent.replace("'s Mood Analysis", "");
            const activeButton = document.querySelector('.mood-tracking-btn.active');
            
            if (!activeButton) return;
            const username = activeButton.getAttribute('data-username');
            
            // Update active button
            document.querySelectorAll('#moodAnalysisModal .filter-btn').forEach(b => {
                b.classList.remove('bg-blue-600', 'text-white');
                b.classList.add('bg-gray-100', 'hover:bg-gray-200');
            });
            this.classList.add('bg-blue-600', 'text-white');
            this.classList.remove('bg-gray-100', 'hover:bg-gray-200');
            
            // Clear the date picker when using filter buttons
            datePicker.clear();
            
            // Show loading in modal
            document.getElementById('recentEntries').innerHTML = '<div class="text-center text-gray-500 py-4">Loading mood data...</div>';
            document.getElementById('insightsContainer').innerHTML = '<div class="text-center text-gray-500 py-4">Loading insights...</div>';
            
            // Fetch new data for this filter
            try {
                const response = await fetch(`fetch_mood_data.php?username=${username}&filter=${filter}`);
                if (!response.ok) throw new Error('Failed to fetch mood data');
                const moodData = await response.json();
                
                // Update modal with data
                updateMoodAnalysisModal(moodData, filter, studentName);
            } catch (error) {
                console.error('Error fetching mood data:', error);
                document.getElementById('recentEntries').innerHTML = '<div class="text-center text-gray-500 py-4">Error loading mood data</div>';
                document.getElementById('insightsContainer').innerHTML = '<div class="text-center text-gray-500 py-4">Error loading insights</div>';
                Swal.fire({
                    title: 'Error',
                    text: 'Failed to load mood data. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    });

    // Apply custom date
    document.getElementById('applyDate').addEventListener('click', async function() {
        const selectedDate = datePicker.selectedDates[0];
        const activeButton = document.querySelector('.mood-tracking-btn.active');
        
        if (!activeButton) return;
        const username = activeButton.getAttribute('data-username');
        const studentName = document.getElementById('modalStudentName').textContent.replace("'s Mood Analysis", "");
        
        if (!selectedDate) {
            Swal.fire({
                title: 'Error',
                text: 'Please select a date',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        const formattedDate = formatDate(selectedDate);
        
        // Show loading in modal
        document.getElementById('recentEntries').innerHTML = '<div class="text-center text-gray-500 py-4">Loading mood data...</div>';
        document.getElementById('insightsContainer').innerHTML = '<div class="text-center text-gray-500 py-4">Loading insights...</div>';
        document.getElementById('modalDateRange').textContent = formattedDate;
        
        // Update filter buttons to show none are active
        document.querySelectorAll('#moodAnalysisModal .filter-btn').forEach(b => {
            b.classList.remove('bg-blue-600', 'text-white');
            b.classList.add('bg-gray-100', 'hover:bg-gray-200');
        });
        
        try {
            const response = await fetch(`fetch_mood_data.php?username=${username}&date=${formattedDate}`);
            if (!response.ok) throw new Error('Failed to fetch mood data');
            const moodData = await response.json();
            
            // Update modal with data
            updateMoodAnalysisModal(moodData, 'date', studentName);
        } catch (error) {
            console.error('Error fetching mood data:', error);
            document.getElementById('recentEntries').innerHTML = '<div class="text-center text-gray-500 py-4">Error loading mood data</div>';
            document.getElementById('insightsContainer').innerHTML = '<div class="text-center text-gray-500 py-4">Error loading insights</div>';
            Swal.fire({
                title: 'Error',
                text: 'Failed to load mood data. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });

    // Helper function to format date as YYYY-MM-DD
    function formatDate(date) {
        const d = new Date(date);
        let month = '' + (d.getMonth() + 1);
        let day = '' + d.getDate();
        const year = d.getFullYear();

        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;

        return [year, month, day].join('-');
    }

    // Function to update the modal with mood data
    function updateMoodAnalysisModal(moodData, filter, studentName) {
        // Validate moodData
        if (!moodData) {
            console.error('No moodData provided');
            document.getElementById('recentEntries').innerHTML = '<div class="text-center text-red-500 py-4">Error: No data received</div>';
            return;
        }
        
        // Update date range label
        let dateLabel = '';
        switch(filter) {
            case 'today': dateLabel = 'Today'; break;
            case 'week': dateLabel = 'Last 7 Days'; break;
            case 'month': dateLabel = 'Last 30 Days'; break;
            case 'year': dateLabel = 'Last 12 Months'; break;
            case 'date': 
                // Label already set for specific date
                break;
            default: dateLabel = 'Last 7 Days';
        }
        
        if (filter !== 'date') {
            document.getElementById('modalDateRange').textContent = dateLabel;
        }
        
        // Calculate summary metrics with proper error handling
        const totalEntries = (moodData.distribution || []).reduce((sum, item) => sum + (item.count || 0), 0);
        
        // Fix for NaN average mood calculation
        let avgMood = 0;
        if (moodData.trend && Array.isArray(moodData.trend) && moodData.trend.length > 0) {
            const validTrends = moodData.trend.filter(item => item.avg_mood !== null && !isNaN(item.avg_mood));
            if (validTrends.length > 0) {
                avgMood = validTrends.reduce((sum, item) => sum + parseFloat(item.avg_mood), 0) / validTrends.length;
            }
        }
        
        const mostFrequent = (moodData.distribution && moodData.distribution.length > 0) ? 
            moodData.distribution.reduce((max, item) => item.count > max.count ? item : max, moodData.distribution[0]) : 
            { mood_level: 0, count: 0, percentage: 0 };
        
        const positiveEntries = (moodData.distribution && moodData.distribution.length > 0) ?
            moodData.distribution
                .filter(item => item.mood_level >= 4)
                .reduce((sum, item) => sum + item.count, 0) : 0;
        const positivityRatio = totalEntries > 0 ? Math.round((positiveEntries / totalEntries) * 100) : 0;
        
        // Update summary cards with proper error handling
        document.getElementById('totalEntries').textContent = totalEntries;
        document.getElementById('totalEntriesLabel').textContent = `${totalEntries} total`;
        document.getElementById('avgMoodValue').textContent = isNaN(avgMood) ? '0.0' : avgMood.toFixed(1);
        document.getElementById('avgMoodEmoji').textContent = (avgMood > 0 && !isNaN(avgMood)) ? moodNames[Math.round(avgMood)].emoji : '-';
        document.getElementById('frequentMoodEmoji').textContent = mostFrequent.mood_level > 0 ? moodNames[mostFrequent.mood_level].emoji : '-';
        document.getElementById('frequentMoodPercent').textContent = mostFrequent.mood_level > 0 ? `${mostFrequent.percentage}%` : '0%';
        document.getElementById('positivityRatio').textContent = `${positivityRatio}%`;
        
        // Update insights
        updateInsights(moodData.trend, moodData.distribution, totalEntries, avgMood, mostFrequent, positivityRatio);
        
        // Update charts
        updateTrendChart(moodData, filter);
        updateDistributionChart(moodData);
        
        // Update recent entries
        updateRecentEntries(moodData.entries);
    }

    // Function to update insights
    function updateInsights(trendData, distData, totalEntries, avgMood, mostFrequent, positivityRatio) {
        const insightsContainer = document.getElementById('insightsContainer');
        
        if (totalEntries === 0) {
            insightsContainer.innerHTML = `
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <div class="text-blue-800">No data available yet</div>
                    <div class="text-sm text-blue-600 mt-1">No mood entries found for this period</div>
                </div>
            `;
            return;
        }
        
        // Handle NaN or invalid average mood
        const validAvgMood = (avgMood > 0 && !isNaN(avgMood)) ? avgMood : 0;
        const moodLevel = Math.round(validAvgMood);
        const moodEmoji = (moodLevel > 0 && moodLevel <= 5) ? moodNames[moodLevel].emoji : '-';
        const moodName = (moodLevel > 0 && moodLevel <= 5) ? moodNames[moodLevel].name : 'No data';
        
        let insightEmoji, insightText;
        
        if (validAvgMood > 4) {
            insightEmoji = "🌟";
            insightText = `This student is generally feeling happy! Their average mood is ${moodName} 
                          and their most frequent mood is ${moodNames[mostFrequent.mood_level].name}.`;
        } else if (validAvgMood > 3) {
            insightEmoji = "👍";
            insightText = `This student is doing well overall. Their average mood is ${moodName} 
                          with ${moodNames[mostFrequent.mood_level].name} being their most frequent mood.`;
        } else {
            insightEmoji = "💭";
            insightText = `This student has been feeling more down recently. Their average mood is ${moodName} 
                          with ${moodNames[mostFrequent.mood_level].name} being most common.`;
        }
        
        insightsContainer.innerHTML = `
            <div class="space-y-4">
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                    <h4 class="font-medium text-blue-800 mb-2">Mood Summary</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="bg-white p-2 rounded text-center">
                            <div class="text-xs text-gray-500">Total Entries</div>
                            <div class="text-xl font-bold text-blue-600">${totalEntries}</div>
                        </div>
                        <div class="bg-white p-2 rounded text-center">
                            <div class="text-xs text-gray-500">Average Mood</div>
                            <div class="text-xl font-bold text-blue-600">${moodEmoji} ${validAvgMood.toFixed(1)}</div>
                        </div>
                        <div class="bg-white p-2 rounded text-center">
                            <div class="text-xs text-gray-500">Most Frequent</div>
                            <div class="text-xl font-bold text-blue-600">${moodNames[mostFrequent.mood_level].emoji} ${mostFrequent.percentage}%</div>
                        </div>
                        <div class="bg-white p-2 rounded text-center">
                            <div class="text-xs text-gray-500">Positivity</div>
                            <div class="text-xl font-bold text-blue-600">${positivityRatio}%</div>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-lg border">
                    <div class="flex items-start gap-3">
                        <div class="text-2xl">${insightEmoji}</div>
                        <div class="text-sm text-gray-600">${insightText}</div>
                    </div>
                </div>
            </div>
        `;
    }

    // Function to update the trend chart
    function updateTrendChart(moodData, filter) {
        const ctx = document.getElementById('modalTrendChart').getContext('2d');
        
        // Destroy previous chart if it exists
        if (window.trendChart) {
            window.trendChart.destroy();
        }
        
        // Check if moodData and trend exist
        if (!moodData || !moodData.trend || !Array.isArray(moodData.trend)) {
            console.error('Invalid moodData or trend data:', moodData);
            return;
        }
        
        // Prepare labels based on filter
        let labels = [];
        if (filter === 'today') {
            // For today, show hours in 12-hour format (1am, 2pm, etc.)
            labels = moodData.trend.map(item => {
                const hour = item.time_unit;
                const date = new Date();
                date.setHours(hour, 0, 0, 0);
                return date.toLocaleTimeString('en-US', { 
                    hour: 'numeric', 
                    hour12: true 
                }).toLowerCase();
            });
        } else if (filter === 'week') {
            // Show actual dates like mood_graphs.php
            labels = moodData.trend.map(item => {
                const date = new Date(item.time_unit);
                return date.toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric' 
                });
            });
        } else if (filter === 'month') {
            labels = moodData.trend.map(item => {
                const date = new Date(item.time_unit);
                return date.toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric' 
                });
            });
        } else if (filter === 'year') {
            // Show actual months with data like mood_graphs.php
            labels = moodData.trend.map(item => {
                console.log('Year data:', item);
                const timeUnit = item.time_unit;
                
                // If time_unit is a number (month), use current year
                if (typeof timeUnit === 'number') {
                    const currentYear = new Date().getFullYear();
                    const date = new Date(currentYear, timeUnit - 1, 1);
                    return date.toLocaleDateString('en-US', { 
                        month: 'short', 
                        year: 'numeric' 
                    });
                }
                
                // If time_unit is a date string (YYYY-MM-01 format)
                if (timeUnit && timeUnit.includes('-')) {
                    const [year, month] = timeUnit.split('-');
                    const date = new Date(parseInt(year), parseInt(month) - 1, 1);
                    return date.toLocaleDateString('en-US', { 
                        month: 'short', 
                        year: 'numeric' 
                    });
                }
                
                return 'Invalid';
            });
        } else if (filter === 'date') {
            // For specific date, show hours in 12-hour format (1am, 2pm, etc.)
            labels = moodData.trend.map(item => {
                const hour = item.time_unit;
                const date = new Date();
                date.setHours(hour, 0, 0, 0);
                return date.toLocaleTimeString('en-US', { 
                    hour: 'numeric', 
                    hour12: true 
                }).toLowerCase();
            });
        }
        
        window.trendChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Average Mood',
                    data: moodData.trend.map(item => item.avg_mood),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.3,
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#3b82f6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Mood: ${context.raw.toFixed(1)}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        min: 1,
                        max: 5,
                        ticks: {
                            stepSize: 1,
                            callback: function(value) {
                                return moodNames[value] ? moodNames[value].emoji + ' ' + value : value;
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Function to update the distribution chart
    function updateDistributionChart(moodData) {
        const ctx = document.getElementById('modalDistChart').getContext('2d');
        
        // Destroy previous chart if it exists
        if (window.distChart) {
            window.distChart.destroy();
        }
        
        // Prepare data
        const labels = moodData.distribution.map(item => 
            `${moodNames[item.mood_level].emoji} ${moodNames[item.mood_level].name}`);
        const data = moodData.distribution.map(item => item.count);
        const colors = moodData.distribution.map(item => moodNames[item.mood_level].bar_color);
        const percentages = moodData.distribution.map(item => item.percentage);
        
        window.distChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Mood Count',
                    data: data,
                    backgroundColor: colors,
                    borderColor: 'rgba(255, 255, 255, 0.8)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.label}: ${context.raw} entries (${percentages[context.dataIndex]}%)`;
                            }
                        }
                    },
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        title: {
                            display: true,
                            text: 'Number of Entries'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Function to update recent entries
    function updateRecentEntries(entries) {
        const container = document.getElementById('recentEntries');
        const downloadBtn = document.getElementById('downloadMoodReportModal');
        container.innerHTML = '';
        
        if (entries.length === 0) {
            container.innerHTML = '<div class="text-center text-gray-500 py-4">No mood entries found</div>';
            // Hide download button when no data
            if (downloadBtn) {
                downloadBtn.classList.add('hidden');
            }
            return;
        }
        
        // Show download button when there is data
        if (downloadBtn) {
            downloadBtn.classList.remove('hidden');
        }
        
        entries.forEach(entry => {
            const hoursAgo = entry.hours_ago;
            const timeText = hoursAgo < 1 ? 'Less than an hour ago' : 
                           (hoursAgo < 24 ? `${hoursAgo} ${hoursAgo === 1 ? 'hour' : 'hours'} ago` : 
                           entry.formatted_date);
            
            const entryEl = document.createElement('div');
            entryEl.className = 'mood-entry p-2 border-b last:border-b-0 flex items-start gap-3 cursor-pointer hover:bg-blue-50';
            entryEl.setAttribute('data-note', entry.notes ? entry.notes.replace(/'/g, "\\'") : '');
            entryEl.setAttribute('data-mood', `${moodNames[entry.mood_level].emoji} ${moodNames[entry.mood_level].name}`);
            entryEl.setAttribute('data-time', timeText);
            entryEl.innerHTML = `
                <div class="text-xl mt-1">${moodNames[entry.mood_level].emoji}</div>
                <div class="flex-1 min-w-0">
                    <div class="font-medium text-sm">${moodNames[entry.mood_level].name}</div>
                    <div class="text-xs text-gray-500">${timeText}</div>
                    ${entry.notes ? `
                    <div class="note-preview text-xs text-gray-600 mt-1">
                        ${entry.notes.substring(0, 50)}${entry.notes.length > 50 ? '...' : ''}
                    </div>
                    ` : ''}
                </div>
            `;
            container.appendChild(entryEl);
        });
        
        // Make each entry clickable to view details
        document.querySelectorAll('.mood-entry').forEach(item => {
            item.addEventListener('click', function() {
                const note = this.getAttribute('data-note') || '';
                const mood = this.getAttribute('data-mood') || '';
                const time = this.getAttribute('data-time') || '';

                document.getElementById('modalNote').textContent = note || 'No additional notes provided';
                document.getElementById('modalMood').textContent = mood;
                document.getElementById('modalTime').textContent = time;
                document.getElementById('noteModal').classList.remove('hidden');
            });
        });
    }

    // Close note modal
    document.getElementById('closeNoteModal').addEventListener('click', () => {
        document.getElementById('noteModal').classList.add('hidden');
    });

    // Close modal when clicking outside
    document.getElementById('noteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });

    // Appointment item click handler
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.appointment-item').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const name = item.getAttribute('data-name');
                const date = item.getAttribute('data-date');
                const time = item.getAttribute('data-time');

                Swal.fire({
                    title: `${name}`,
                    html: `<p><strong>Date:</strong> ${date}</p><p><strong>Time:</strong> ${time}</p>`,
                    icon: 'info',
                    confirmButtonText: 'Close',
                    confirmButtonColor: '#007BFF'
                });
            });
        });
    });

    // Sidebar functionality
    const menuBtn = document.getElementById('menu-btn');
    const sidebar = document.getElementById('sidebar');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');

    menuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

    closeSidebarBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

    // Initialize filter buttons
    document.querySelectorAll('#moodAnalysisModal .filter-btn').forEach(btn => {
        if (btn.getAttribute('data-filter') === 'week') {
            btn.classList.add('bg-blue-600', 'text-white');
            btn.classList.remove('bg-gray-100', 'hover:bg-gray-200');
        }
    });

    // Edit Profile Modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        const editProfileBtn = document.getElementById('editProfileBtn');
        const editProfileModal = document.getElementById('editProfileModal');
        const closeEditProfileModal = document.getElementById('closeEditProfileModal');
        const cancelEditProfile = document.getElementById('cancelEditProfile');

        if (editProfileBtn) {
            editProfileBtn.addEventListener('click', (e) => {
                e.preventDefault();
                editProfileModal.classList.remove('hidden');
            });
        }

        if (closeEditProfileModal) {
            closeEditProfileModal.addEventListener('click', () => {
                editProfileModal.classList.add('hidden');
            });
        }

        if (cancelEditProfile) {
            cancelEditProfile.addEventListener('click', () => {
                editProfileModal.classList.add('hidden');
            });
        }

        // Close modal when clicking outside (scoped safely)
        if (editProfileModal) {
            editProfileModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                }
            });
        }
    });

    // Toggle password visibility in modal
    document.querySelectorAll('#editProfileModal .toggle-visibility').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('.password-input');
            const existingIcon = btn.querySelector('i');
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            if (existingIcon) {
                existingIcon.classList.toggle('fa-eye', !show);
                existingIcon.classList.toggle('fa-eye-slash', show);
            } else {
                // Backfill icon if not present (older markup)
                btn.textContent = '';
                const icon = document.createElement('i');
                icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
                btn.appendChild(icon);
            }
        });
    });

    // Live confirm match hint
    const newPwdCon = document.getElementById('new_password_consultant');
    const confirmPwdCon = document.getElementById('confirm_password_consultant');
    const matchHintCon = document.getElementById('matchHintConsultant');
    if (newPwdCon && confirmPwdCon && matchHintCon) {
        const updateHint = () => {
            if (confirmPwdCon.value.length === 0) { matchHintCon.textContent = ''; return; }
            matchHintCon.textContent = newPwdCon.value === confirmPwdCon.value ? 'Passwords match' : 'Passwords do not match';
            matchHintCon.className = 'text-xs mt-1 ' + (newPwdCon.value === confirmPwdCon.value ? 'text-green-600' : 'text-red-600');
        };
        newPwdCon.addEventListener('input', updateHint);
        confirmPwdCon.addEventListener('input', updateHint);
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
</script>

<script>
    // Fetch and update consultation requests notification badge
    function updateConsultationBadge() {
        const badge = document.getElementById('consultationBadge');
        if (!badge) return;
        
        fetch('get_pending_requests_count.php')
            .then(response => response.json())
            .then(data => {
                const count = data.count || 0;
                if (count > 0) {
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            })
            .catch(error => {
                console.error('Error fetching pending requests count:', error);
                badge.classList.add('hidden');
            });
    }
    
    // Update badge on page load and periodically
    document.addEventListener('DOMContentLoaded', function() {
        updateConsultationBadge();
        // Refresh badge every 30 seconds
        setInterval(updateConsultationBadge, 30000);
    });
</script>

<?php include 'default_password_prompt.php'; ?>
<?php include 'userfloatingicon.php'; ?>

<?php include 'footer.php'; ?>

</body>
</html>