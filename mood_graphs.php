<?php
// mood_graphs.php
require_once 'includes.php';

if (empty($_SESSION['username'])) {
    header("Location: landing.php");
    exit();
}

$username = $_SESSION['username'];
$validFilters = ['today', 'week', 'month', 'year', 'custom'];
$filter = isset($_GET['filter']) && in_array($_GET['filter'], $validFilters) ? $_GET['filter'] : 'week';
$start_date = $_GET['start_date'] ?? null;
$end_date = $_GET['end_date'] ?? null;
$selected_month = $_GET['month'] ?? null;
$selected_date = $_GET['date'] ?? null;

// Handle date selection
if ($selected_date) {
    $filter = 'custom';
    $start_date = $selected_date;
    $end_date = $selected_date;
    $selected_month = null; // Clear month selection if date is selected
}

// Handle month selection
if ($selected_month) {
    $filter = 'custom';
    $start_date = date('Y-m-01', strtotime($selected_month));
    $end_date = date('Y-m-t', strtotime($selected_month));
    $selected_date = null; // Clear date selection if month is selected
}

$moodNames = [
    1 => ['emoji' => '😠', 'name' => 'Angry', 'color' => 'bg-red-100 text-red-800', 'bar_color' => 'rgba(220, 38, 38, 0.7)'],
    2 => ['emoji' => '😰', 'name' => 'Anxious', 'color' => 'bg-orange-100 text-orange-800', 'bar_color' => 'rgba(234, 88, 12, 0.7)'],
    3 => ['emoji' => '😢', 'name' => 'Sad', 'color' => 'bg-blue-100 text-blue-800', 'bar_color' => 'rgba(29, 78, 216, 0.7)'],
    4 => ['emoji' => '😐', 'name' => 'Neutral', 'color' => 'bg-gray-100 text-gray-800', 'bar_color' => 'rgba(107, 114, 128, 0.7)'],
    5 => ['emoji' => '😊', 'name' => 'Happy', 'color' => 'bg-green-100 text-green-800', 'bar_color' => 'rgba(22, 163, 74, 0.7)']
];

function getMoodData($username, $filter, $conn, $start_date = null, $end_date = null) {
    try {
        // Date range conditions
        $date_condition = "";
        $group_by = "";
        $date_format = "";
        
        // For custom date range (including single date)
        if ($filter === 'custom' && $start_date && $end_date) {
            if ($start_date == $end_date) {
                // Single date selected - show hourly data
                $date_condition = "DATE(entry_date) = '$start_date'";
                $group_by = "HOUR(entry_date)";
                $date_format = "HOUR(entry_date) AS time_unit";
            } else {
                // Date range selected - show daily data
                $date_condition = "entry_date BETWEEN '$start_date' AND '$end_date'";
                $group_by = "DATE(entry_date)";
                $date_format = "DATE(entry_date) AS time_unit";
            }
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
        $trend_data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Get distribution data
        $dist_query = "SELECT mood_level, 
                      COUNT(*) AS count,
                      ROUND(COUNT(*)/(SELECT COUNT(*) FROM mood_entries WHERE username = ?" . 
                      ($date_condition ? " AND $date_condition" : "") . ")*100,1) AS percentage
                      FROM mood_entries m
                      WHERE username = ?" . 
                      ($date_condition ? " AND $date_condition" : "") . 
                      " GROUP BY mood_level
                      ORDER BY mood_level ASC";
        
        $stmt = $conn->prepare($dist_query);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $dist_data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Get all entries (removed LIMIT 5)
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
        $entries = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        return [
            'trend' => $trend_data,
            'distribution' => $dist_data,
            'entries' => $entries
        ];
    } catch (Exception $e) {
        error_log($e->getMessage());
        return ['trend' => [], 'distribution' => [], 'entries' => []];
    }
}

function generateInsights($trend_data, $dist_data, $moodNames) {
    if (empty($trend_data) || empty($dist_data)) {
        return "<div class='p-4 bg-blue-50 rounded-lg border border-blue-200'>
                  <div class='text-blue-800'>No data available yet</div>
                  <div class='text-sm text-blue-600 mt-1'>Track your first mood to see insights appear here</div>
                </div>";
    }

    // Calculate metrics
    $total_entries = array_sum(array_column($dist_data, 'count'));
    $avg_mood = round(array_sum(array_map(
        fn($entry) => $entry['mood_level'] * $entry['count'], 
        $dist_data
    )) / $total_entries, 2);
    
    $most_frequent = array_reduce($dist_data, function($carry, $item) {
        return ($carry['count'] ?? 0) < $item['count'] ? $item : $carry;
    }, []);
    
    // Positivity metrics
    $positive = array_sum(array_map(
        fn($entry) => in_array($entry['mood_level'], [4,5]) ? $entry['count'] : 0, 
        $dist_data
    ));
    $positivity_ratio = round(($positive / $total_entries) * 100);
    
    // Generate HTML
    $html = "<div class='space-y-4'>";
    
    // Summary Card
    $html .= "<div class='bg-blue-50 p-4 rounded-lg border border-blue-200'>
                <h4 class='font-medium text-blue-800 mb-2'>Your Mood Summary</h4>
                <div class='grid grid-cols-2 md:grid-cols-4 gap-3'>
                  <div class='bg-white p-2 rounded text-center'>
                    <div class='text-xs text-gray-500'>Total Entries</div>
                    <div class='text-xl font-bold text-blue-600'>$total_entries</div>
                  </div>
                  <div class='bg-white p-2 rounded text-center'>
                    <div class='text-xs text-gray-500'>Average Mood</div>
                    <div class='text-xl font-bold text-blue-600'>{$moodNames[round($avg_mood)]['emoji']} " . round($avg_mood, 1) . "</div>
                  </div>
                  <div class='bg-white p-2 rounded text-center'>
                    <div class='text-xs text-gray-500'>Most Frequent</div>
                    <div class='text-xl font-bold text-blue-600'>{$moodNames[$most_frequent['mood_level']]['emoji']} {$most_frequent['percentage']}%</div>
                  </div>
                  <div class='bg-white p-2 rounded text-center'>
                    <div class='text-xs text-gray-500'>Positivity</div>
                    <div class='text-xl font-bold text-blue-600'>$positivity_ratio%</div>
                  </div>
                </div>
              </div>";
    
    // Key Insight
    $html .= "<div class='bg-white p-4 rounded-lg border'>
                <div class='flex items-start gap-3'>
                  <div class='text-2xl'>";
    
    if ($avg_mood > 4) {
        $html .= "🌟";
        $html .= "</div><div class='text-sm text-gray-600'>You're generally feeling happy! Your average mood is {$moodNames[round($avg_mood)]['name']} " . 
                " and your most frequent mood is {$moodNames[$most_frequent['mood_level']]['name']}.";
    } elseif ($avg_mood > 3) {
        $html .= "👍";
        $html .= "</div><div class='text-sm text-gray-600'>You're doing well overall. Your average mood is {$moodNames[round($avg_mood)]['name']} " . 
                " with {$moodNames[$most_frequent['mood_level']]['name']} being your most frequent mood.";
    } else {
        $html .= "💭";
        $html .= "</div><div class='text-sm text-gray-600'>You've been feeling more down recently. Your average mood is {$moodNames[round($avg_mood)]['name']} " . 
                " with {$moodNames[$most_frequent['mood_level']]['name']} being most common.";
    }
    
    $html .= "</div></div></div>";
    
    $html .= "</div>"; // Close space-y-4
    
    return $html;
}

function getDateRangeLabel($filter, $start_date, $end_date, $selected_month, $selected_date) {
    if ($selected_date) {
        return date('M j, Y', strtotime($selected_date));
    }
    
    if ($selected_month) {
        return date('F Y', strtotime($selected_month));
    }
    
    switch ($filter) {
        case 'today': return date('M j, Y');
        case 'week': return "Last 7 Days";
        case 'month': return "Last 30 Days";
        case 'year': return "Last 12 Months";
        case 'custom': 
            if ($start_date == $end_date) {
                return date('M j, Y', strtotime($start_date));
            }
            $start = date('M j, Y', strtotime($start_date));
            $end = date('M j, Y', strtotime($end_date));
            return "$start to $end";
        default: return "Recent Data";
    }
}

// Get data
$mood_data = getMoodData($username, $filter, $conn, $start_date, $end_date);
$date_label = getDateRangeLabel($filter, $start_date, $end_date, $selected_month, $selected_date);
$insights = generateInsights($mood_data['trend'], $mood_data['distribution'], $moodNames);


// Prepare chart data
$trend_labels = [];
$trend_values = [];
$dist_labels = [];
$dist_values = [];
$dist_colors = [];
$dist_percentages = [];

// Trend data
foreach ($mood_data['trend'] as $entry) {
    if ($selected_date || ($filter == 'custom' && $start_date == $end_date)) {
        $trend_labels[] = date('ga', mktime($entry['time_unit'], 0, 0));
    } elseif ($selected_month || ($filter == 'custom' && $start_date != $end_date)) {
        $trend_labels[] = date('jS', strtotime($entry['time_unit']));
    } elseif ($filter == 'today') {
        $trend_labels[] = date('ga', mktime($entry['time_unit'], 0, 0));
    } elseif ($filter == 'week') {
        $trend_labels[] = date('M j', strtotime($entry['time_unit']));
    } elseif ($filter == 'month') {
        $trend_labels[] = date('M j', strtotime($entry['time_unit']));
    } elseif ($filter == 'year') {
        $trend_labels[] = date('M Y', strtotime($entry['time_unit']));
    }
    $trend_values[] = round($entry['avg_mood'], 2);
}

// Distribution data
foreach ($mood_data['distribution'] as $entry) {
    $dist_labels[] = $moodNames[$entry['mood_level']]['emoji'] . ' ' . 
                     $moodNames[$entry['mood_level']]['name'];
    $dist_values[] = $entry['count'];
    $dist_colors[] = $moodNames[$entry['mood_level']]['bar_color'];
    $dist_percentages[] = $entry['percentage'];
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>TheraCare</title>

    <!-- CDN Links (CSS) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-trendline"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <!-- External CSS -->
    <link href="styles.css" rel="stylesheet"/>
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
            -webkit-box-orient: vertical;
            overflow: hidden;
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
    </style>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen m-0 p-0">

 <!-- Floating username icon -->

<!-- Full page layout wrapper -->
<div class="flex min-h-screen">
    <!-- Sidebar -->
<aside id="sidebar" class="w-64 bg-blue-900 text-white lg:fixed lg:top-0 lg:left-0 lg:h-screen overflow-y-auto 
    fixed inset-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 z-50">          <div class="h-24 flex items-center justify-center border-b border-blue-800">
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
<div class="flex-1 flex items-center justify-center lg:ml-64">


        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 
                    backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>

        <main class="flex flex-col w-full p-0">
    <!-- Header Image -->
    <div class="flex justify-center border-b border-gray-300">
        <img alt="A woman in a gray turtleneck and jeans sitting on a couch talking to a man in light blue scrubs sitting on another couch" class="w-full object-cover" src="theracareheader.png" style="height: 300px;">
    </div>

    <!-- Title and Action Buttons -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 px-4 pt-4 pb-2">
        <div>
            <h1 class="text-2xl font-bold text-blue-900">Mood Analysis</h1>
            <div class="text-lg text-blue-700"><?= $date_label ?></div>
        </div>
        <div class="flex flex-col sm:flex-row gap-2">
            <?php if (!empty($mood_data['entries']) && is_array($mood_data['entries']) && count($mood_data['entries']) > 0): ?>
            <button onclick="downloadMoodReport()" 
                    class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-download"></i> Download Report
            </button>
            <?php endif; ?>
            <button onclick="location.href='mood_tracker.php'" 
                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left"></i> Back to Tracker
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white px-4 py-3 rounded-lg shadow-sm mb-4 mx-4">
        <div class="flex flex-wrap gap-2 mb-3">
            <button onclick="setFilter('today')" class="filter-btn px-4 py-2 rounded-lg <?= $filter === 'today' && !$selected_month && !$selected_date ? 'active' : 'bg-gray-100 hover:bg-gray-200' ?>">
                Today
            </button>
            <button onclick="setFilter('week')" class="filter-btn px-4 py-2 rounded-lg <?= $filter === 'week' && !$selected_month && !$selected_date ? 'active' : 'bg-gray-100 hover:bg-gray-200' ?>">
                Last 7 Days
            </button>
            <button onclick="setFilter('month')" class="filter-btn px-4 py-2 rounded-lg <?= $filter === 'month' && !$selected_month && !$selected_date ? 'active' : 'bg-gray-100 hover:bg-gray-200' ?>">
                Last 30 Days
            </button>
            <button onclick="setFilter('year')" class="filter-btn px-4 py-2 rounded-lg <?= $filter === 'year' && !$selected_month && !$selected_date ? 'active' : 'bg-gray-100 hover:bg-gray-200' ?>">
                Last Year
            </button>
        </div>
        
        <!-- Date Range Pickers -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Date</label>
                <input type="date" name="date" value="<?= $selected_date ?>" onchange="setCustomDate(this.value)" 
                       class="w-full border rounded-lg px-3 py-2" max="<?= date('Y-m-d') ?>">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Month</label>
                <input type="month" name="month" value="<?= $selected_month ?>" onchange="setMonth(this.value)" 
                       class="w-full border rounded-lg px-3 py-2" max="<?= date('Y-m') ?>">
            </div>
        </div>
    </div>

    <!-- Main Content and Sidebar -->
    <div class="main-content flex flex-col lg:flex-row gap-4 px-4 pb-4">
        <div class="flex-1">
            <!-- Insights -->
            <?= $insights ?>

            <!-- Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <!-- Mood Trend Chart -->
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <h3 class="font-semibold mb-3 text-blue-800 flex items-center gap-2">
                        <i class="fas fa-chart-line text-blue-500"></i> Mood Trend Over Time
                        <span class="text-sm font-normal text-gray-500">(Higher is better)</span>
                    </h3>
                    <div class="chart-container">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>

                <!-- Mood Distribution Chart -->
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <h3 class="font-semibold mb-3 text-blue-800 flex items-center gap-2">
                        <i class="fas fa-chart-pie text-green-500"></i> Mood Distribution
                    </h3>
                    <div class="chart-container">
                        <canvas id="distChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

       <!-- Recent Entries Sidebar -->
<div class="lg:w-80 flex-shrink-0">
    <div class="bg-white p-4 rounded-lg shadow-sm">
        <div class="flex justify-between items-center mb-3">
            <h3 class="font-semibold text-lg text-blue-800 flex items-center gap-2">
                <i class="fas fa-history text-purple-500"></i> Recent Mood Entries
            </h3>
            <span class="text-sm text-gray-500">
                <?= array_sum(array_column($mood_data['distribution'], 'count')) ?> total
            </span>
        </div>

        <?php if (!empty($mood_data['entries']) && is_array($mood_data['entries']) && count($mood_data['entries']) > 0): ?>
            <!-- Scrollable container added here -->
            <div class="border rounded-lg overflow-hidden max-h-[400px] overflow-y-auto">
                <?php foreach ($mood_data['entries'] as $entry): 
                    $hours_ago = $entry['hours_ago'];
                    $time_text = $hours_ago < 1 ? 'Less than an hour ago' : 
                                ($hours_ago < 24 ? "$hours_ago " . ($hours_ago == 1 ? 'hour' : 'hours') . ' ago' : 
                                $entry['formatted_date']);
                ?>
                    <div class="mood-entry p-2 border-b last:border-b-0 flex items-start gap-3">
                        <div class="text-xl mt-1"><?= $moodNames[$entry['mood_level']]['emoji'] ?></div>
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-sm"><?= $moodNames[$entry['mood_level']]['name'] ?></div>
                            <div class="text-xs text-gray-500"><?= $time_text ?></div>
                            <?php if (!empty($entry['notes'])): ?>
                                <div class="note-preview text-xs text-gray-600 mt-1">
                                    <?= htmlspecialchars($entry['notes']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($entry['notes'])): ?>
                            <button onclick="showFullNote('<?= htmlspecialchars($entry['notes']) ?>', '<?= $moodNames[$entry['mood_level']]['name'] ?>', '<?= $time_text ?>')" 
                                    class="text-blue-600 hover:text-blue-800 text-xs whitespace-nowrap">
                                View
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-6 text-gray-500">
                <i class="fas fa-clipboard-list text-3xl mb-2 text-gray-300"></i>
                <div>No mood entries found for this period</div>
            </div>
        <?php endif; ?>
    </div>
</div>

    </div>
     <div class="h-16 md:h-24"></div>
</main>

    </div>

</div>
<!-- Note Modal -->
<div id="noteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 max-w-2xl w-full mx-4 max-h-[80vh] overflow-y-auto">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 id="modalMood" class="text-xl font-bold"></h3>
                <p id="modalTime" class="text-sm text-gray-500"></p>
            </div>
            <button onclick="document.getElementById('noteModal').classList.add('hidden')" 
                    class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <p id="modalNote" class="whitespace-pre-line break-words overflow-wrap-anywhere"></p>
    </div>
</div>

<!-- External JavaScript -->
<script>


// Set filter function
function setFilter(filter) {
    const params = new URLSearchParams();
    params.set('filter', filter);
    params.delete('date');
    params.delete('month');
    window.location.search = params.toString();
}

// Set custom date
function setCustomDate(date) {
    if (!date) return;
    const params = new URLSearchParams();
    params.set('date', date);
    params.delete('month');
    params.delete('filter');
    window.location.search = params.toString();
}

// Set month
function setMonth(month) {
    if (!month) return;
    const params = new URLSearchParams();
    params.set('month', month);
    params.delete('date');
    params.delete('filter');
    window.location.search = params.toString();
}

// Show full note modal
function showFullNote(note, mood, time) {
    document.getElementById('modalNote').textContent = note;
    document.getElementById('modalMood').textContent = mood;
    document.getElementById('modalTime').textContent = time;
    document.getElementById('noteModal').classList.remove('hidden');
}

// Download mood report
function downloadMoodReport() {
    // Additional safety check - ensure there's data before allowing download
    const moodEntries = <?= json_encode($mood_data['entries']) ?>;
    if (!moodEntries || moodEntries.length === 0) {
        alert('No mood data available to download. Please track some moods first.');
        return;
    }
    
    // Show loading state
    const downloadBtn = event.target;
    const originalText = downloadBtn.innerHTML;
    downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDF...';
    downloadBtn.disabled = true;
    
    // Get current URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    
    // Build download URL with current filter parameters
    let downloadUrl = 'download_mood_report.php?';
    urlParams.forEach((value, key) => {
        downloadUrl += key + '=' + encodeURIComponent(value) + '&';
    });
    
    // Remove trailing ampersand
    downloadUrl = downloadUrl.slice(0, -1);
    
    // Create a temporary link and trigger download
    const link = document.createElement('a');
    link.href = downloadUrl;
    link.download = 'mood_report.pdf';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    // Reset button state after a short delay
    setTimeout(() => {
        downloadBtn.innerHTML = originalText;
        downloadBtn.disabled = false;
    }, 2000);
}

document.addEventListener('DOMContentLoaded', function() {
    // Trend Chart
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($trend_labels) ?>,
            datasets: [{
                label: 'Average Mood',
                data: <?= json_encode($trend_values) ?>,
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
                            const moods = <?= json_encode(array_column($moodNames, 'emoji')) ?>;
                            return moods[value-1] + ' ' + value;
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

    // Distribution Chart
    const distCtx = document.getElementById('distChart').getContext('2d');
    new Chart(distCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($dist_labels) ?>,
            datasets: [{
                label: 'Mood Count',
                data: <?= json_encode($dist_values) ?>,
                backgroundColor: <?= json_encode($dist_colors) ?>,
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
                            return `${context.label}: ${context.raw} entries (${<?= json_encode($dist_percentages) ?>[context.dataIndex]}%)`;
                        }
                    }
                },
                legend: {
                    display: false
                },
                datalabels: {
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
        },
        plugins: [ChartDataLabels]
    });
    
    // Close modal when clicking outside
    document.getElementById('noteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });
});               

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



<!-- External Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="scripts.js" defer></script>

</body>
</html>