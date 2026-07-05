<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/config.php';

// Set timezone to Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
	header('Location: login.php');
	exit();
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) { die('DB error'); }

// Set MySQL session timezone to match PHP timezone (Asia/Manila = +08:00)
$conn->query("SET time_zone = '+08:00'");

$students = [];
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$gradeLevel = isset($_GET['grade_level']) ? trim($_GET['grade_level']) : '';
$section = isset($_GET['section']) ? trim($_GET['section']) : '';
$sortBy = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'name';
$sortOrder = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'asc';
$perPage = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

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

// Build ORDER BY clause
$orderBy = '';
switch ($sortBy) {
    case 'name':
        $orderBy = "last_name $sortOrder, first_name $sortOrder";
        break;
    case 'username':
        $orderBy = "username $sortOrder";
        break;
    case 'grade':
        $orderBy = "grade_level $sortOrder, section $sortOrder";
        break;
    default:
        $orderBy = "last_name $sortOrder, first_name $sortOrder";
}

// Count total for pagination
$countSql = "SELECT COUNT(*) AS total FROM users WHERE $whereClause";
$countStmt = $conn->prepare($countSql);
if (!empty($params)) {
    $countStmt->bind_param($paramTypes, ...$params);
}
$countStmt->execute();
$countRes = $countStmt->get_result();
$total = (int)($countRes->fetch_assoc()['total'] ?? 0);
$countStmt->close();

// Fetch current page
$fetchSql = "SELECT id, username, first_name, last_name, email, grade_level, section 
    FROM users 
    WHERE $whereClause
    ORDER BY $orderBy
    LIMIT ? OFFSET ?";
$stmt = $conn->prepare($fetchSql);
$allParams = array_merge($params, [$perPage, $offset]);
$allParamTypes = $paramTypes . 'ii';
$stmt->bind_param($allParamTypes, ...$allParams);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) { $students[] = $row; }
$stmt->close();

// Get unique grade levels and sections for filters
$gradeStmt = $conn->prepare("SELECT DISTINCT grade_level FROM users WHERE user_type = 'student' AND grade_level IS NOT NULL ORDER BY grade_level");
$gradeStmt->execute();
$gradeLevels = $gradeStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$gradeStmt->close();

$sectionStmt = $conn->prepare("SELECT DISTINCT section FROM users WHERE user_type = 'student' AND section IS NOT NULL ORDER BY section");
$sectionStmt->execute();
$sections = $sectionStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$sectionStmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Students List - TheraCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .progress-bar {
            width: 100%;
            height: 8px;
            background-color: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background-color: #3b82f6;
            transition: width 0.3s ease;
        }
        .note-preview {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .mood-entry:nth-child(even) { background-color: #f8fafc; }
        .mood-entry:hover { background-color: #f1f5f9; }
        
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
        /* Ensure chatbot is above sidebar/footer; use shared positioning from styles.css */
        #chat-icon { z-index: 10000 !important; }
        #chat-box { z-index: 10001 !important; }
        
        /* Color-coded attention priority system */
        .student-row[title] {
            cursor: help;
        }
        
        /* Mobile tooltip */
        .mobile-tooltip {
            position: fixed;
            background: #1f2937;
            color: white;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.4;
            max-width: 300px;
            z-index: 10000;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            display: none;
            word-wrap: break-word;
        }
        
        .mobile-tooltip.show {
            display: block;
        }
        
        .mobile-tooltip::after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-top: 8px solid #1f2937;
            top: 100%;
        }
        
        /* Arrow pointing up when tooltip is below */
        .mobile-tooltip[style*="--arrow-direction: up"]::after {
            top: -8px;
            border-top: none;
            border-bottom: 8px solid #1f2937;
        }
        
        #interventionToggle:checked + span {
            color: #1d4ed8;
            font-weight: 600;
        }
        
        /* Attention Level Color Classes */
        .attention-urgent {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%) !important;
            border-left: 4px solid #dc2626 !important;
            border-right: 4px solid #dc2626 !important;
        }
        
        .attention-elevated {
            background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%) !important;
            border-left: 4px solid #ea580c !important;
            border-right: 4px solid #ea580c !important;
        }
        
        .attention-moderate {
            background: linear-gradient(135deg, #fefce8 0%, #fde047 100%) !important;
            border-left: 4px solid #eab308 !important;
            border-right: 4px solid #eab308 !important;
        }
        
        .attention-mild {
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%) !important;
            border-left: 4px solid #0ea5e9 !important;
            border-right: 4px solid #0ea5e9 !important;
        }
        
        .attention-stable {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%) !important;
            border-left: 4px solid #16a34a !important;
            border-right: 4px solid #16a34a !important;
        }
        
        .attention-none {
            background: #ffffff !important;
            border-left: 4px solid #e5e7eb !important;
            border-right: 4px solid #e5e7eb !important;
        }
        
        
        /* Hover effects for attention rows */
        .attention-urgent:hover {
            background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%) !important;
            transform: translateX(2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
        }
        
        .attention-elevated:hover {
            background: linear-gradient(135deg, #fff7ed 0%, #fdba74 100%) !important;
            transform: translateX(2px);
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.15);
        }
        
        .attention-moderate:hover {
            background: linear-gradient(135deg, #fefce8 0%, #facc15 100%) !important;
            transform: translateX(2px);
            box-shadow: 0 4px 12px rgba(234, 179, 8, 0.15);
        }
        
        .attention-mild:hover {
            background: linear-gradient(135deg, #e0f2fe 0%, #7dd3fc 100%) !important;
            transform: translateX(2px);
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.15);
        }
        
        .attention-stable:hover {
            background: linear-gradient(135deg, #f0fdf4 0%, #bbf7d0 100%) !important;
            transform: translateX(2px);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.15);
        }
        
        /* Color Legend Styles */
        .color-legend {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .legend-title {
            font-weight: 600;
            color: #374151;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .legend-items {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 8px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
        }
        
        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }
        
        .legend-urgent { background: #dc2626; }
        .legend-elevated { background: #ea580c; }
        .legend-moderate { background: #eab308; }
        .legend-mild { background: #0ea5e9; }
        .legend-stable { background: #16a34a; }
        .legend-none { background: #e5e7eb; }
        
    </style>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen">
    <div class="flex min-h-screen">
        <aside id="sidebar" class="w-64 bg-blue-900 text-white lg:fixed lg:top-0 lg:left-0 lg:h-screen overflow-y-auto fixed inset-y-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 z-50">
            <div class="h-24 flex items-center justify-center border-b border-blue-800">
                <h1 class="text-4xl font-normal"><span class="text-cyan-400 font-bold underline-thera">Thera</span>Care</h1>
            </div>
            <nav class="flex flex-col mt-4 space-y-1">
                <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="consultant.php">
                    <lord-icon src="https://cdn.lordicon.com/wmwqvixz.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                    <span>Home</span>
                </a>
                <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="community_blogcon.php">
                    <lord-icon src="https://cdn.lordicon.com/zpxybbhl.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                    <span>Community Blog</span>
                </a>
                <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="central_request_table.php">
                    <lord-icon src="https://cdn.lordicon.com/xljvqlng.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                    <span class="relative">Consultation Requests
                        <span id="consultationBadge" class="hidden absolute -top-1 -right-3 bg-red-500 text-white text-xs font-bold rounded-full h-5 min-w-[20px] flex items-center justify-center px-1.5">0</span>
                    </span>
                </a>
                <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="students.php">
                    <lord-icon src="https://cdn.lordicon.com/ajyyzcwv.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                    <span>Students List</span>
                </a>
                <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="learningmaterialsgc.php">
                    <lord-icon src="https://cdn.lordicon.com/omiqopzf.json" trigger="morph" state="morph-book" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                    <span>Learning Materials</span>
                </a>
                <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="consultant.php">
                    <lord-icon src="https://cdn.lordicon.com/hrjifpbq.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                    <span>Profile</span>
                </a>
                <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="logout.php">
                    <lord-icon src="https://cdn.lordicon.com/gwvmctbb.json" trigger="hover" stroke="bold" colors="primary:#ffffff,secondary:#ffffff" style="width:24px;height:24px"></lord-icon>
                    <span>Logout</span>
                </a>
            </nav>
            <button id="closeSidebarBtn" class="lg:hidden absolute top-0 right-0 p-4 text-white"><i class="fas fa-times"></i></button>
        </aside>

        <div class="flex-1 w-full lg:pl-64">
            <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40">
                <i class="fas fa-arrow-right"></i>
            </button>

            <main class="flex flex-col w-full p-6">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold">Students List</h1>
                </div>
                
                <!-- Filters and Search -->
                <div class="bg-white rounded-lg shadow-md p-4 mb-6">
                    <form method="get" id="filterForm">
                        <div class="flex flex-col sm:flex-row flex-wrap gap-4 items-end">
                            <!-- Search Bar -->
                            <div class="flex flex-col sm:flex-row gap-2 w-full">
                                <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search by name, student number, grade level, or section" class="px-3 py-2 border border-gray-300 rounded-md w-full sm:w-80 flex-1"/>
                            <div class="flex gap-2">
                                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 whitespace-nowrap flex-1 sm:flex-none">Search</button>
                                <?php if ($q !== '' || $gradeLevel !== '' || $section !== '' || $sortBy !== 'name' || $sortOrder !== 'asc'): ?>
                                    <a href="students.php" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-50 whitespace-nowrap flex-1 sm:flex-none text-center">Clear All</a>
                                <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Grade Level Filter -->
                            <div class="w-full sm:w-auto">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Grade Level</label>
                                <select name="grade_level" class="px-3 py-2 border border-gray-300 rounded-md auto-submit w-full sm:w-auto">
                                    <option value="">All Grades</option>
                                    <?php foreach ($gradeLevels as $grade): ?>
                                    <option value="<?php echo htmlspecialchars($grade['grade_level']); ?>" <?php echo $gradeLevel === $grade['grade_level'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($grade['grade_level']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <!-- Section Filter -->
                            <div class="w-full sm:w-auto">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Section</label>
                                <select name="section" class="px-3 py-2 border border-gray-300 rounded-md auto-submit w-full sm:w-auto">
                                    <option value="">All Sections</option>
                                    <?php foreach ($sections as $sec): ?>
                                    <option value="<?php echo htmlspecialchars($sec['section']); ?>" <?php echo $section === $sec['section'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($sec['section']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <!-- Sort By -->
                            <div class="w-full sm:w-auto">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                                <select name="sort_by" class="px-3 py-2 border border-gray-300 rounded-md auto-submit w-full sm:w-auto">
                                    <option value="name" <?php echo $sortBy === 'name' ? 'selected' : ''; ?>>Name</option>
                                    <option value="username" <?php echo $sortBy === 'username' ? 'selected' : ''; ?>>Student Number</option>
                                    <option value="grade" <?php echo $sortBy === 'grade' ? 'selected' : ''; ?>>Grade & Section</option>
                                </select>
                            </div>
                            
                            <!-- Sort Order -->
                            <div class="w-full sm:w-auto">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                                <select name="sort_order" class="px-3 py-2 border border-gray-300 rounded-md auto-submit w-full sm:w-auto">
                                    <option value="asc" <?php echo $sortOrder === 'asc' ? 'selected' : ''; ?>>Ascending</option>
                                    <option value="desc" <?php echo $sortOrder === 'desc' ? 'selected' : ''; ?>>Descending</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

		<!-- Color Legend -->
		<div class="color-legend">
			<div class="legend-title">
				<i class="fas fa-palette text-blue-600"></i>
				Concern Severity Color Guide
			</div>
			<div class="legend-items">
				<div class="legend-item">
					<div class="legend-color legend-elevated"></div>
					<span>Has a very high number of concerns (26+ concerns) - Needs Additional Support</span>
				</div>
				<div class="legend-item">
					<div class="legend-color legend-moderate"></div>
					<span>Has Several Concerns (15-25 concerns) - May Benefit from Support</span>
				</div>
				<div class="legend-item">
					<div class="legend-color legend-mild"></div>
					<span>Has Some Concerns (6-14 concerns) - Managing Well</span>
				</div>
				<div class="legend-item">
					<div class="legend-color legend-stable"></div>
					<span>Few to No Concerns (1-5 concerns) - Doing Great</span>
				</div>
				<div class="legend-item">
					<div class="legend-color legend-none"></div>
					<span>No Data - No Assessment Available</span>
				</div>
			</div>
                </div>

		<!-- Attention Priority Controls -->
		<div class="bg-white rounded-lg shadow-md p-4 mb-6">
			<div class="flex items-center justify-between">
				<div class="flex items-center space-x-4">
					<label class="flex items-center space-x-2 cursor-pointer">
						<input type="checkbox" id="interventionToggle" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
						<span class="text-sm text-gray-700">Sort by most concerns (most in-need of attention first)</span>
					</label>
				</div>
				<div class="flex items-center space-x-4">
					<label class="text-sm text-gray-700">Time Period:</label>
					<select id="timeFilter" class="text-sm border border-gray-300 rounded px-2 py-1 focus:ring-blue-500 focus:border-blue-500">
						<option value="all">All Time</option>
						<option value="today">Today</option>
						<option value="7days">Last 7 Days</option>
						<option value="30days">Last 30 Days</option>
						<option value="90days">Last 90 Days</option>
					</select>
				</div>
			</div>
		</div>

		<!-- Attention Statistics Summary -->
		<div id="attentionStats" class="bg-white rounded-lg shadow-md p-4 mb-6 hidden">
			<div class="flex items-center justify-between mb-4">
				<h3 class="text-lg font-semibold text-gray-800 flex items-center">
					<i class="fas fa-chart-pie text-blue-600 mr-2"></i>
					Concern Priority Summary (All Students)
				</h3>
				<span id="statsTimePeriod" class="text-sm text-gray-500"></span>
			</div>
			<div class="grid grid-cols-2 md:grid-cols-5 gap-4">
				<div class="text-center">
					<div class="text-2xl font-bold text-orange-600" id="elevatedCount">0</div>
					<div class="text-xs text-gray-500">Has very high number of concerns</div>
				</div>
				<div class="text-center">
					<div class="text-2xl font-bold text-yellow-600" id="moderateCount">0</div>
					<div class="text-xs text-gray-500">Has Several Concerns</div>
				</div>
				<div class="text-center">
					<div class="text-2xl font-bold text-sky-500" id="mildCount">0</div>
					<div class="text-xs text-gray-500">Has Some Concerns</div>
				</div>
				<div class="text-center">
					<div class="text-2xl font-bold text-green-700" id="stableCount">0</div>
					<div class="text-xs text-gray-500">Few to No Concerns</div>
				</div>
				<div class="text-center">
					<div class="text-2xl font-bold text-gray-500" id="noDataCount">0</div>
					<div class="text-xs text-gray-500">No Data</div>
				</div>
			</div>
		</div>

		<div class="bg-white rounded-xl shadow p-4 overflow-x-auto">
			<table class="min-w-full text-sm">
				<thead>
					<tr class="bg-blue-50 text-blue-800">
						<th class="p-3 text-left">Name</th>
						<th class="p-3 text-left">Student Number</th>
						<th class="p-3 text-left">Grade & Section</th>
						<th class="p-3 text-left">Actions</th>
					</tr>
				</thead>
				<tbody class="divide-y" id="studentsTableBody">
					<?php foreach ($students as $s): ?>
					<tr class="hover:bg-blue-50 student-row" data-username="<?php echo htmlspecialchars($s['username']); ?>">
						<td class="p-3">
							<button class="text-blue-700 hover:underline student-profile-btn" data-username="<?php echo htmlspecialchars($s['username']); ?>" data-fullname="<?php echo htmlspecialchars($s['first_name'].' '.$s['last_name']); ?>">
								<?php echo htmlspecialchars($s['last_name'].', '.$s['first_name']); ?>
							</button>
						</td>
						<td class="p-3"><?php echo htmlspecialchars($s['username']); ?></td>
						<td class="p-3"><?php echo htmlspecialchars(($s['grade_level'] ?? '').(($s['grade_level']&&$s['section'])?' - ':'').($s['section'] ?? '')); ?></td>
						<td class="p-3">
							<button class="bg-blue-600 text-white px-3 py-1 rounded text-xs mr-2 mood-btn" data-username="<?php echo htmlspecialchars($s['username']); ?>" data-fullname="<?php echo htmlspecialchars($s['first_name'].' '.$s['last_name']); ?>">Mood Tracking</button>
							<button class="bg-purple-600 text-white px-3 py-1 rounded text-xs assess-btn" data-username="<?php echo htmlspecialchars($s['username']); ?>" data-fullname="<?php echo htmlspecialchars($s['first_name'].' '.$s['last_name']); ?>">Self Assessment</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			
			<?php 
			  $totalPages = max(1, (int)ceil(($total ?? 0) / $perPage));
			  if ($totalPages > 1): 
			?>
			<div class="mt-6 flex flex-col items-center">
				<div class="text-sm text-gray-600 mb-3">Showing page <?php echo $page; ?> of <?php echo $totalPages; ?> (<?php echo $total; ?> students)</div>
				<nav class="flex items-center gap-2">
					<?php 
					$queryParams = [];
					if ($q !== '') $queryParams['q'] = $q;
					if ($gradeLevel !== '') $queryParams['grade_level'] = $gradeLevel;
					if ($section !== '') $queryParams['section'] = $section;
					if ($sortBy !== 'name') $queryParams['sort_by'] = $sortBy;
					if ($sortOrder !== 'asc') $queryParams['sort_order'] = $sortOrder;
					$baseQuery = http_build_query($queryParams);
					$baseQ = $baseQuery ? '&' . $baseQuery : '';
					?>
					<a class="px-3 py-1 border rounded <?php echo $page<=1?'opacity-50 pointer-events-none':''; ?>" href="students.php?page=<?php echo max(1,$page-1); ?><?php echo $baseQ; ?>">Prev</a>
					<?php for ($p = max(1,$page-2); $p <= min($totalPages, $page+2); $p++): ?>
						<a class="px-3 py-1 border rounded <?php echo $p===$page?'bg-blue-600 text-white border-blue-600':''; ?>" href="students.php?page=<?php echo $p; ?><?php echo $baseQ; ?>"><?php echo $p; ?></a>
					<?php endfor; ?>
					<a class="px-3 py-1 border rounded <?php echo $page>=$totalPages?'opacity-50 pointer-events-none':''; ?>" href="students.php?page=<?php echo min($totalPages,$page+1); ?><?php echo $baseQ; ?>">Next</a>
				</nav>
			</div>
			<?php endif; ?>
		</div>
            </main>
        </div>
    </div>

    <!-- Mobile Tooltip -->
    <div id="mobileTooltip" class="mobile-tooltip"></div>

    <!-- Profile Modal -->
	<div id="studentProfileModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
		<div class="bg-white rounded-lg shadow-lg w-full max-w-3xl max-h-[90vh] overflow-y-auto">
			<div class="flex justify-between items-center border-b p-4">
				<h3 class="text-xl font-bold text-blue-900" id="studentProfileTitle">Student Profile</h3>
				<button id="closeStudentProfile" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times"></i></button>
			</div>
			<div class="p-4 space-y-4">
				<div id="studentBasicInfo" class="bg-blue-50 p-4 rounded border"></div>
			</div>
		</div>
	</div>

    <!-- Mood Analysis Modal -->
    <div id="moodAnalysisModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-6xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center border-b p-4">
                <h3 class="text-xl font-bold text-blue-900" id="modalStudentName">Student's Mood Analysis</h3>
                <div class="flex items-center gap-3">
                    <button id="downloadMoodReportModal" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors text-sm hidden">
                        <i class="fas fa-download"></i> Download Report
                    </button>
                    <button id="closeMoodModal" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times"></i></button>
                </div>
            </div>
            <div class="p-4 space-y-6">
                <!-- Filter buttons -->
                <div class="flex gap-2 mb-4">
                    <button class="filter-btn bg-blue-600 text-white px-4 py-2 rounded text-sm" data-filter="today">Today</button>
                    <button class="filter-btn bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded text-sm" data-filter="week">Last 7 Days</button>
                    <button class="filter-btn bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded text-sm" data-filter="month">Last 30 Days</button>
                    <button class="filter-btn bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded text-sm" data-filter="year">Last 12 Months</button>
                </div>
                
                <!-- Date range display -->
                <div class="text-sm text-gray-600" id="modalDateRange">Last 7 Days</div>
                
                <!-- Summary cards -->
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
                
                <!-- Charts row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white p-4 rounded-lg border">
                        <h4 class="font-semibold mb-3">Mood Trend</h4>
                        <div class="h-64">
                            <canvas id="modalTrendChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-lg border">
                        <h4 class="font-semibold mb-3">Mood Distribution</h4>
                        <div class="h-64">
                            <canvas id="modalDistChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Insights and Recent Entries -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white p-4 rounded-lg border">
                        <h4 class="font-semibold mb-3">Insights</h4>
                        <div id="insightsContainer">
                            <div class="text-center text-gray-500 py-4">Loading insights...</div>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-lg border">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-semibold text-lg text-blue-800 flex items-center gap-2">
                                <i class="fas fa-history text-purple-500"></i> Recent Mood Entries
                            </h4>
                            <span class="text-sm text-gray-500" id="totalEntriesLabel">0 total</span>
                        </div>
                        <div class="border rounded-lg overflow-hidden max-h-[400px] overflow-y-auto" id="recentEntries">
                            <div class="text-center text-gray-500 py-4">Loading mood data...</div>
                        </div>
                    </div>
                </div>
                
                <!-- Close button -->
                <div class="flex justify-center pt-4">
                    <button id="closeMoodModalBottom" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Self Assessment Modal (History Only) -->
    <div id="selfAssessmentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-6xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center border-b p-4">
                <h3 class="text-xl font-bold text-blue-900" id="modalAssessmentStudentName">Student's Self Assessment</h3>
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
                    <button id="closeAssessmentModalBottom" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Assessment Modal -->
    <div id="detailedAssessmentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-6xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center border-b p-4">
                <h3 class="text-xl font-bold text-blue-900">Assessment Details</h3>
                <button class="text-gray-500 hover:text-gray-700" id="closeDetailedAssessmentModal"><i class="fas fa-times"></i></button>
            </div>
            <div class="p-4" id="detailedAssessmentContent">
                <!-- Content will be dynamically inserted here -->
            </div>
        </div>
    </div>


	<script>
    // Mood names mapping (matching consultant.php)
    const moodNames = {
        1: { emoji: '😠', name: 'Angry', color: 'bg-red-100 text-red-800', bar_color: 'rgba(220, 38, 38, 0.7)' },
        2: { emoji: '😰', name: 'Anxious', color: 'bg-orange-100 text-orange-800', bar_color: 'rgba(234, 88, 12, 0.7)' },
        3: { emoji: '😢', name: 'Sad', color: 'bg-blue-100 text-blue-800', bar_color: 'rgba(29, 78, 216, 0.7)' },
        4: { emoji: '😐', name: 'Neutral', color: 'bg-gray-100 text-gray-800', bar_color: 'rgba(107, 114, 128, 0.7)' },
        5: { emoji: '😊', name: 'Happy', color: 'bg-green-100 text-green-800', bar_color: 'rgba(22, 163, 74, 0.7)' }
    };

    // Attention priority data
    console.log('Script starting...');
    let interventionData = [];
    let isInterventionMode = false;
    let currentTimeFilter = 'all';
    console.log('Global variables initialized');

    // Profile modal wiring (details only, no redundant buttons)
	document.querySelectorAll('.student-profile-btn').forEach(btn => {
		btn.addEventListener('click', async () => {
			const username = btn.getAttribute('data-username');
			const fullName = btn.getAttribute('data-fullname');
			document.getElementById('studentProfileTitle').textContent = fullName;
		const info = document.getElementById('studentBasicInfo');
		document.getElementById('studentProfileModal').classList.remove('hidden');
            info.innerHTML = '<div class="text-gray-600">Loading profile...</div>';
			try {
				const res = await fetch(`get_user.php?username=${encodeURIComponent(username)}`);
				if (res.ok) {
					const data = await res.json();
					const u = data.user || {};
				info.innerHTML = `
					<div class="grid grid-cols-1 md:grid-cols-2 gap-3">
						<div><span class="text-gray-500">Username:</span> <span class="font-semibold text-blue-900">${u.username || username}</span></div>
						<div><span class="text-gray-500">Name:</span> <span class="font-semibold text-blue-900">${fullName}</span></div>
						<div><span class="text-gray-500">Email:</span> <span class="font-semibold text-blue-900">${u.email || '-'}</span></div>
						<div><span class="text-gray-500">Grade & Section:</span> <span class="font-semibold text-blue-900">${[u.grade_level, u.section].filter(Boolean).join(' - ') || '-'}</span></div>
					</div>
					<div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
						<p class="text-sm text-gray-600 sm:flex-1">Need to reach out? Send a gentle reminder encouraging this student to book a counseling session.</p>
						<button 
							class="request-appointment-btn inline-flex items-center justify-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-md shadow"
							data-username="${u.username || username}"
							data-fullname="${fullName}"
						>
							<i class="fas fa-calendar-alt mr-2"></i> Recommend for Appointment
						</button>
					</div>`;

				const requestBtn = info.querySelector('.request-appointment-btn');
				if (requestBtn) {
					requestBtn.addEventListener('click', async () => {
						const { isConfirmed, value } = await Swal.fire({
							title: 'Send Appointment Recommendation?',
							html: `
								<p style="margin-bottom: 15px;">We will notify ${fullName} to schedule a counseling session.</p>
								<label for="appointment-message" style="display: block; margin-bottom: 8px; font-weight: 500;">Add a message (optional):</label>
								<textarea 
									id="appointment-message" 
									class="swal2-textarea" 
									placeholder="e.g., Hi, are you available this day ___ at this time slot ___?"
									style="width: 100%; max-width: 100%; height: 100px; padding: 10px; margin: 0; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; resize: none; overflow-y: auto; overflow-x: hidden; box-sizing: border-box; word-wrap: break-word;"
								></textarea>
							`,
							icon: 'question',
							showCancelButton: true,
							confirmButtonText: 'Send Recommendation',
							cancelButtonText: 'Cancel',
							confirmButtonColor: '#6b21a8',
							focusConfirm: false,
							preConfirm: () => {
								const message = document.getElementById('appointment-message').value.trim();
								return message || null;
							}
						});

						if (!isConfirmed) {
							return;
						}

						requestBtn.disabled = true;
						requestBtn.classList.add('opacity-70', 'cursor-not-allowed');

						try {
							const response = await fetch('create_appointment_nudge.php', {
								method: 'POST',
								headers: {
									'Content-Type': 'application/json',
									'X-Requested-With': 'XMLHttpRequest'
								},
								body: JSON.stringify({ 
									student_username: username,
									message: value || ''
								})
							});

							const data = await response.json();
							if (data.success) {
								await Swal.fire('Sent!', data.message || 'The student has been notified.', 'success');
							} else {
								requestBtn.disabled = false;
								requestBtn.classList.remove('opacity-70', 'cursor-not-allowed');
								Swal.fire('Oops', data.message || 'Unable to send request right now.', 'error');
							}
						} catch (error) {
							requestBtn.disabled = false;
							requestBtn.classList.remove('opacity-70', 'cursor-not-allowed');
							Swal.fire('Error', 'A network error occurred. Please try again.', 'error');
						}
					});
				}
				} else { info.textContent = 'Profile details unavailable.'; }
			} catch(e) { info.textContent = 'Profile details unavailable.'; }
		});
	});

	document.getElementById('closeStudentProfile').addEventListener('click', () => {
		document.getElementById('studentProfileModal').classList.add('hidden');
	});

    // Mood Tracking button handlers
    document.querySelectorAll('.mood-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const username = btn.getAttribute('data-username');
            const fullName = btn.getAttribute('data-fullname');
            await openMoodModalForUser(username, fullName);
        });
    });

    // Self Assessment button handlers
    document.querySelectorAll('.assess-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const username = btn.getAttribute('data-username');
            const fullName = btn.getAttribute('data-fullname');
            await openAssessmentModalForUser(username, fullName);
        });
    });

    // Modal close handlers
    document.getElementById('closeMoodModal').addEventListener('click', () => {
        document.getElementById('moodAnalysisModal').classList.add('hidden');
    });
    document.getElementById('closeMoodModalBottom').addEventListener('click', () => {
        document.getElementById('moodAnalysisModal').classList.add('hidden');
    });

    // Download mood report from modal
    document.getElementById('downloadMoodReportModal').addEventListener('click', function() {
        const username = window.__currentMoodUsername;
        if (!username) {
            Swal.fire({
                title: 'No Student Selected',
                text: 'Please select a student first to download their mood report.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }
        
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
    document.getElementById('closeAssessmentModal').addEventListener('click', () => {
        document.getElementById('selfAssessmentModal').classList.add('hidden');
    });
    document.getElementById('closeAssessmentModalBottom').addEventListener('click', () => {
        document.getElementById('selfAssessmentModal').classList.add('hidden');
    });
    document.getElementById('closeDetailedAssessmentModal').addEventListener('click', () => {
        document.getElementById('detailedAssessmentModal').classList.add('hidden');
    });

    // Helpers to reuse consultant modals behavior
    async function openMoodModalForUser(username, fullName) {
      const modal = document.getElementById('moodAnalysisModal');
      if (!modal) return;
      modal.classList.remove('hidden');
      document.getElementById('modalStudentName').textContent = `${fullName}'s Mood Analysis`;
      document.getElementById('recentEntries').innerHTML = '<div class="text-center text-gray-500 py-4">Loading mood data...</div>';
      document.getElementById('insightsContainer').innerHTML = '<div class="text-center text-gray-500 py-4">Loading insights...</div>';
      document.getElementById('modalDateRange').textContent = 'Last 7 Days';
      // Hide download button initially until data is loaded
      const downloadBtn = document.getElementById('downloadMoodReportModal');
      if (downloadBtn) {
        downloadBtn.classList.add('hidden');
      }
      try {
        window.__currentMoodUsername = username;
        const response = await fetch(`fetch_mood_data.php?username=${encodeURIComponent(username)}&filter=week`);
        if (!response.ok) throw new Error('Failed to fetch mood data');
        const moodData = await response.json();
        updateMoodAnalysisModal(moodData, 'week', fullName);
      } catch (err) {
        document.getElementById('recentEntries').innerHTML = '<div class="text-center text-gray-500 py-4">Error loading mood data</div>';
        document.getElementById('insightsContainer').innerHTML = '<div class="text-center text-gray-500 py-4">Error loading insights</div>';
      }
    }

    async function openAssessmentModalForUser(username, fullName) {
      const modal = document.getElementById('selfAssessmentModal');
      if (!modal) return;
      modal.classList.remove('hidden');
      document.getElementById('modalAssessmentStudentName').textContent = `${fullName}'s Self Assessment`;
      
      // Reset filter to "All Time" when opening modal
      document.getElementById('startDate').value = '';
      document.getElementById('endDate').value = '';
      document.getElementById('activeFilterDisplay').classList.add('hidden');
      
      // Reset button states
      document.querySelectorAll('.date-filter-btn').forEach(btn => {
        btn.classList.remove('bg-blue-600', 'text-white');
        btn.classList.add('bg-gray-100', 'hover:bg-gray-200');
      });
      document.querySelector('[data-filter="all"]').classList.remove('bg-gray-100', 'hover:bg-gray-200');
      document.querySelector('[data-filter="all"]').classList.add('bg-blue-600', 'text-white');
      
      // History only
      fetchAssessmentHistory(username, 'all');
    }

    // Mood Analysis functions (ported from consultant.php)
    function updateMoodAnalysisModal(moodData, filter, fullName) {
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

    // Wire filter buttons to use current student in the modal
    document.querySelectorAll('#moodAnalysisModal .filter-btn').forEach(btn => {
      btn.addEventListener('click', async function() {
        const filter = this.getAttribute('data-filter');
        const nameTitle = document.getElementById('modalStudentName').textContent;
        const fullName = nameTitle.replace("'s Mood Analysis", '');
        const lastUsername = window.__currentMoodUsername;
        if (!lastUsername) return;
        // toggle active styles
        document.querySelectorAll('#moodAnalysisModal .filter-btn').forEach(b => {
          b.classList.remove('bg-blue-600','text-white');
          b.classList.add('bg-gray-100','hover:bg-gray-200');
        });
        this.classList.add('bg-blue-600','text-white');
        this.classList.remove('bg-gray-100','hover:bg-gray-200');
        document.getElementById('recentEntries').innerHTML = '<div class="text-center text-gray-500 py-4">Loading mood data...</div>';
        document.getElementById('insightsContainer').innerHTML = '<div class="text-center text-gray-500 py-4">Loading insights...</div>';
        try {
          const res = await fetch(`fetch_mood_data.php?username=${encodeURIComponent(lastUsername)}&filter=${encodeURIComponent(filter)}`);
          if (!res.ok) throw new Error('Failed to fetch mood data');
          const data = await res.json();
          updateMoodAnalysisModal(data, filter, fullName);
        } catch (e) {
          document.getElementById('recentEntries').innerHTML = '<div class="text-center text-gray-500 py-4">Error loading mood data</div>';
          document.getElementById('insightsContainer').innerHTML = '<div class="text-center text-gray-500 py-4">Error loading insights</div>';
        }
      });
    });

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

    function updateDistributionChart(moodData) {
      const ctx = document.getElementById('modalDistChart').getContext('2d');
      if (window.distChart) window.distChart.destroy();
      const labels = (moodData.distribution || []).map(i => `${moodNames[i.mood_level].emoji} ${moodNames[i.mood_level].name}`);
      const data = (moodData.distribution || []).map(i => i.count);
      const colors = (moodData.distribution || []).map(i => moodNames[i.mood_level].bar_color);
      const percentages = (moodData.distribution || []).map(i => i.percentage);
      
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

    function updateRecentEntries(entries) {
      const container = document.getElementById('recentEntries');
      const downloadBtn = document.getElementById('downloadMoodReportModal');
      container.innerHTML = '';
      if (!entries.length) { 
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
        const el = document.createElement('div');
        el.className = 'mood-entry p-2 border-b last:border-b-0 flex items-start gap-3 cursor-pointer hover:bg-blue-50';
        const timeText = entry.hours_ago < 1 ? 'Less than an hour ago' : (entry.hours_ago < 24 ? `${entry.hours_ago} ${entry.hours_ago === 1 ? 'hour' : 'hours'} ago` : (entry.formatted_date || ''));
        el.setAttribute('data-note', entry.notes || '');
        el.setAttribute('data-mood', `${moodNames[entry.mood_level].emoji} ${moodNames[entry.mood_level].name}`);
        el.setAttribute('data-time', timeText);
        el.innerHTML = `<div class="text-xl mt-1">${moodNames[entry.mood_level].emoji}</div>
          <div class="flex-1 min-w-0">
            <div class="font-medium text-sm">${moodNames[entry.mood_level].name}</div>
            <div class="text-xs text-gray-500">${timeText}</div>
            ${entry.notes ? `<div class="note-preview text-xs text-gray-600 mt-1">${entry.notes.substring(0,50)}${entry.notes.length>50?'...':''}</div>` : ''}
          </div>`;
        container.appendChild(el);
      });
      // Attach click to open note details
      container.querySelectorAll('.mood-entry').forEach(item => {
        item.addEventListener('click', function() {
          const note = this.getAttribute('data-note') || 'No additional notes provided';
          const mood = this.getAttribute('data-mood') || '';
          const time = this.getAttribute('data-time') || '';
          Swal.fire({
            title: mood,
            html: `<div class="text-left"><div class="text-xs text-gray-500 mb-2">${time}</div><div class="whitespace-pre-line">${note}</div></div>`,
            icon: 'info'
          });
        });
      });
    }

    // Self Assessment functions (ported from consultant.php)
    // Removed updateAssessmentModal: no longer needed for history-only view

    // Store current username and all assessments for filtering
    let currentUsername = null;
    let allAssessments = [];

    async function fetchAssessmentHistory(username, dateFilter = null) {
      try {
        currentUsername = username;
        const response = await fetch(`fetch_assessment_history.php?username=${encodeURIComponent(username)}`);
        if (!response.ok) throw new Error('Failed to fetch assessment history');
        const historyData = await response.json();
        allAssessments = historyData.assessments || [];
        
        // Apply date filter if provided
        let filteredAssessments = allAssessments;
        if (dateFilter) {
          filteredAssessments = filterAssessmentsByDate(allAssessments, dateFilter);
        }
        
        updateAssessmentHistory(filteredAssessments);
        updateActiveFilterDisplay(dateFilter);
      } catch (e) {
        document.getElementById('assessmentHistory').innerHTML = '<div class="text-center text-gray-500 py-4">Error loading assessment history</div>';
      }
    }

    function updateAssessmentHistory(assessments) {
      const container = document.getElementById('assessmentHistory');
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
        container.innerHTML = '<div class="text-center text-gray-500 py-4">No assessments found for the selected date range</div>';
        return;
      }
      let html = '<div class="space-y-2">';
      assessments.forEach((a, idx) => {
        // Ensure user_id is present for drill-down
        if (!a.user_id && a.username && a.id) {
          a.user_id = a.user_id || a.id;
        }
        const dateStr = a.assessment_date; // 'YYYY-MM-DD HH:MM:SS' in Manila
        const [datePart, timePart] = dateStr.split(' ');
        const [year, month, day] = datePart.split('-');
        const [hour, minute] = timePart.split(':');
        const monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        let h = parseInt(hour, 10);
        const ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12; if (h === 0) h = 12;
        const formatted = `${monthNames[parseInt(month,10)-1]} ${parseInt(day,10)}, ${year} at ${String(h)}:${String(minute).padStart(2,'0')} ${ampm}`;
        const topCategory = Object.entries(a.top_categories || {})
          .sort(([,x],[,y]) => y - x).slice(0,1)
          .map(([c,s]) => `${c} (${s})`).join(', ');
        html += `
          <div class="assessment-history-item bg-white p-3 rounded-lg border border-gray-200 shadow-sm cursor-pointer hover:bg-blue-50 transition-colors" data-assessment='${JSON.stringify(a)}'>
            <div class="flex justify-between items-center">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                  <span class="text-blue-800 font-bold text-sm">${assessments.length - idx}</span>
                </div>
                <div>
                  <div class="font-medium text-blue-900">Assessment #${assessments.length - idx}</div>
                  <div class="text-sm text-gray-500">${formatted}</div>
                </div>
              </div>
              <div class="flex items-center space-x-4 text-sm">
                <div class="text-center">
                  <div class="font-bold text-blue-600">${a.total_concerns}</div>
                  <div class="text-gray-500">Concerns</div>
                </div>
                <div class="text-center">
                  <div class="font-bold text-blue-600">${a.primary_concerns}</div>
                  <div class="text-gray-500">Primary</div>
                </div>
                <div class="text-blue-600"><i class="fas fa-chevron-right"></i></div>
              </div>
            </div>
            ${topCategory ? `<div class="mt-2 text-sm text-gray-600"><span class="font-medium">Top Area:</span> ${topCategory}</div>` : ''}
          </div>`;
      });
      html += '</div>';
      container.innerHTML = html;
      container.querySelectorAll('.assessment-history-item').forEach(item => {
        item.addEventListener('click', function() {
          const data = JSON.parse(this.getAttribute('data-assessment'));
          showDetailedAssessment(data);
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
          const startDateInput = document.getElementById('startDate').value;
          const endDateInput = document.getElementById('endDate').value;
          if (!startDateInput || !endDateInput) return assessments;
          startDate = new Date(startDateInput);
          endDate = new Date(endDateInput);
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
          const startDate = document.getElementById('startDate').value;
          const endDate = document.getElementById('endDate').value;
          if (startDate && endDate) {
            filterText = `Showing assessments from ${new Date(startDate).toLocaleDateString()} to ${new Date(endDate).toLocaleDateString()}`;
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
        btn.classList.add('bg-gray-100', 'hover:bg-gray-200');
      });
      
      const activeBtn = document.querySelector(`[data-filter="${dateFilter}"]`);
      if (activeBtn) {
        activeBtn.classList.remove('bg-gray-100', 'hover:bg-gray-200');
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
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (!startDate || !endDate) {
          Swal.fire({
            title: 'Invalid Date Range',
            text: 'Please select both start and end dates',
            icon: 'warning'
          });
          return;
        }

        if (new Date(startDate) > new Date(endDate)) {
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
    function showDetailedAssessment(assessment) {
        console.log('showDetailedAssessment called with:', assessment);
        // Fetch detailed assessment data including category items
        fetch(`get_assessment_details.php?id=${assessment.id}&user_id=${assessment.user_id}`)
            .then(response => {
                if (!response.ok) throw new Error('Failed to fetch detailed assessment data');
                return response.json();
            })
            .then(detailedData => {
                assessment = detailedData;
                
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
                            <lord-icon src="https://cdn.lordicon.com/uwcprmpq.json" trigger="hover" colors="primary:#3b82f6" style="width:24px;height:24px"></lord-icon>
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
                    <div class="mb-8">
                        <h2 class="text-xl font-semibold mb-4 flex items-center">
                            <lord-icon src="https://cdn.lordicon.com/ivcjpjrv.json" trigger="hover" colors="primary:#3b82f6" style="width:24px;height:24px"></lord-icon>
                            <span class="ml-2">Step 3 Responses</span>
                        </h2>
                        <div class="bg-gray-50 p-4 rounded-lg border space-y-3">
                            ${assessment.well_rounded ? `
                            <div>
                                <p class="text-sm font-semibold">Do you feel that the items you have marked on the list give a well-rounded picture of your concerns?</p>
                                <p class="text-sm">${assessment.well_rounded === 'yes' ? 'Yes' : 'No'}</p>
                            </div>
                            ` : ''}
                            ${assessment.summary ? `
                            <div>
                                <p class="text-sm font-semibold">How would you summarize your main areas of concern in your own words? Be specific.</p>
                                <p class="text-sm text-gray-700">${assessment.summary}</p>
                            </div>
                            ` : ''}
                        </div>
                    </div>
                    ` : ''}
                    
                    <div class="text-center mt-8 space-x-4">
                        <button id="downloadAssessmentBtn" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded inline-block transition duration-300">
                            <i class="fas fa-download mr-2"></i>Download Assessment
                        </button>
                        <button id="closeDetailedBtn" class="bg-blue-900 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded inline-block transition duration-300">
                            <i class="fas fa-times mr-2"></i>Close
                        </button>
                    </div>
                `;
                document.getElementById('detailedAssessmentContent').innerHTML = detailedContent;
                document.getElementById('detailedAssessmentModal').classList.remove('hidden');
                // Re-attach event listener to close 'X' button (top right)
                setTimeout(function() {
                    var closeXBtn = document.getElementById('closeDetailedAssessmentModal');
                    if (closeXBtn) {
                        closeXBtn.onclick = function() {
                            document.getElementById('detailedAssessmentModal').classList.add('hidden');
                        };
                    }
                }, 0);
                // Add event listener to bottom close button
                var closeBottomBtn = document.getElementById('closeDetailedBtn');
                if (closeBottomBtn) {
                    closeBottomBtn.onclick = function() {
                        document.getElementById('detailedAssessmentModal').classList.add('hidden');
                    };
                }
                // Add event listener to download button
                var downloadBtn = document.getElementById('downloadAssessmentBtn');
                if (downloadBtn) {
                    downloadBtn.onclick = function() {
                        downloadAssessment(assessment.id, assessment);
                    };
                }
                // Add event listeners for category drill-down functionality
                document.querySelectorAll('.category-row').forEach(function(row) {
                    row.addEventListener('click', function() {
                        var container = this.parentElement.querySelector('.category-items');
                        if (container) {
                            container.classList.toggle('hidden');
                        }
                    });
                });
            })
            .catch(error => {
                console.error('Error fetching detailed assessment data:', error);
            });
    }

    // Sidebar toggles
    const menuBtn = document.getElementById('menu-btn');
    const sidebar = document.getElementById('sidebar');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');
    if (menuBtn && sidebar && closeSidebarBtn) {
        menuBtn.addEventListener('click', () => sidebar.classList.toggle('-translate-x-full'));
        closeSidebarBtn.addEventListener('click', () => sidebar.classList.toggle('-translate-x-full'));
    }

    // Load attention priority data
    async function loadInterventionData() {
        try {
            console.log('Loading attention priority data...');
            const response = await fetch('get_student_intervention_data.php', {
                method: 'GET',
                credentials: 'include', // Include cookies for session
                cache: 'no-cache', // Don't cache the request
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });
            console.log('Response status:', response.status);
            
            if (!response.ok) {
                const errorData = await response.json();
                console.error('API Error:', errorData);
                if (response.status === 401) {
                    console.error('Authentication failed. Please log in.');
                    alert('Please log in to view attention priority data.');
                } else if (response.status === 403) {
                    console.error('Access denied. Consultant/Admin/Staff access required.');
                    alert('Consultant, Admin, or Staff access required to view attention priority data.');
                }
                throw new Error('Failed to fetch attention priority data: ' + response.status);
            }
            
            const data = await response.json();
            console.log('Attention priority data loaded:', data);
            interventionData = data.students || [];
            console.log('Available usernames in data:', interventionData.map(s => s.username));
            console.log('Full data structure:', interventionData);
            return data;
        } catch (error) {
            console.error('Error loading attention priority data:', error);
            return { students: [] };
        }
    }

    // Filter assessments by time period
    function filterAssessmentsByTime(assessments, timeFilter) {
        if (timeFilter === 'all') return assessments;
        
        // Get current date/time in Manila timezone (UTC+8)
        // Since database stores dates in Manila timezone, we need to compare in Manila time
        const now = new Date();
        const manilaOffset = 8 * 60; // Manila is UTC+8 (in minutes)
        const localOffset = now.getTimezoneOffset(); // Local timezone offset (in minutes)
        // Convert current time to Manila timezone
        const manilaNow = new Date(now.getTime() + (localOffset + manilaOffset) * 60 * 1000);
        
        // Helper function to format date as YYYY-MM-DD in Manila timezone
        function formatManilaDate(date) {
            const year = date.getUTCFullYear();
            const month = String(date.getUTCMonth() + 1).padStart(2, '0');
            const day = String(date.getUTCDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }
        
        let startDate, endDate;
        
        switch (timeFilter) {
            case 'today':
                // Get today's date in Manila timezone (YYYY-MM-DD format)
                const todayManila = formatManilaDate(manilaNow);
                startDate = new Date(todayManila + 'T00:00:00+08:00'); // Manila timezone
                endDate = new Date(todayManila + 'T23:59:59+08:00'); // Manila timezone
                break;
            case '7days':
                const sevenDaysAgo = new Date(manilaNow);
                sevenDaysAgo.setUTCDate(manilaNow.getUTCDate() - 7);
                const sevenDaysAgoStr = formatManilaDate(sevenDaysAgo);
                const todayStr = formatManilaDate(manilaNow);
                startDate = new Date(sevenDaysAgoStr + 'T00:00:00+08:00');
                endDate = new Date(todayStr + 'T23:59:59+08:00');
                break;
            case '30days':
                const thirtyDaysAgo = new Date(manilaNow);
                thirtyDaysAgo.setUTCDate(manilaNow.getUTCDate() - 30);
                const thirtyDaysAgoStr = formatManilaDate(thirtyDaysAgo);
                const todayStr30 = formatManilaDate(manilaNow);
                startDate = new Date(thirtyDaysAgoStr + 'T00:00:00+08:00');
                endDate = new Date(todayStr30 + 'T23:59:59+08:00');
                break;
            case '90days':
                const ninetyDaysAgo = new Date(manilaNow);
                ninetyDaysAgo.setUTCDate(manilaNow.getUTCDate() - 90);
                const ninetyDaysAgoStr = formatManilaDate(ninetyDaysAgo);
                const todayStr90 = formatManilaDate(manilaNow);
                startDate = new Date(ninetyDaysAgoStr + 'T00:00:00+08:00');
                endDate = new Date(todayStr90 + 'T23:59:59+08:00');
                break;
            default:
                return assessments;
        }
        
        return assessments.filter(assessment => {
            const assessmentDateStr = assessment.assessment_date;
            if (!assessmentDateStr) return false;
            
            // Parse the assessment date - database format is typically 'YYYY-MM-DD HH:MM:SS'
            // Treat it as Manila timezone since that's what the database uses
            let assessmentDate;
            if (assessmentDateStr.includes('T')) {
                // ISO format with timezone
                assessmentDate = new Date(assessmentDateStr);
            } else {
                // MySQL datetime format (YYYY-MM-DD HH:MM:SS) - treat as Manila timezone
                // Replace space with T and add Manila timezone offset
                const dateTimeStr = assessmentDateStr.replace(' ', 'T') + '+08:00';
                assessmentDate = new Date(dateTimeStr);
            }
            
            // Compare dates
            return assessmentDate >= startDate && assessmentDate <= endDate;
        });
    }

    // Calculate attention data for filtered time period
    function calculateFilteredAttentionData(student, timeFilter) {
        const filteredAssessments = filterAssessmentsByTime(student.assessments, timeFilter);
        
        if (filteredAssessments.length === 0) {
            return {
                intervention_score: 0,
                intervention_level: 'none',
                total_concerns: 0,
                primary_concerns: 0,
                concern_categories: 0,
                recent_assessment_days: null,
                urgency_message: `No assessment data available for ${timeFilter === 'all' ? 'all time' : timeFilter}`,
                category_breakdown: [],
                needs_attention: false,
                avg_concerns_per_assessment: 0,
                avg_primary_concerns_per_assessment: 0,
                assessment_count: 0
            };
        }
        
        // Calculate totals for filtered assessments
        let totalConcerns = 0;
        let totalPrimaryConcerns = 0;
        let categoryCounts = {};
        let recentAssessment = null;
        let minDaysSinceAssessment = Infinity;
        
        // Initialize category counts
        const categories = ['Health', 'Financial', 'Social', 'Emotional', 'Academic', 'Career', 'Institutional'];
        categories.forEach(cat => categoryCounts[cat] = 0);
        
        // Process each filtered assessment
        filteredAssessments.forEach(assessment => {
            const concerns = JSON.parse(assessment.concerns_selected || '[]');
            const primaryConcerns = JSON.parse(assessment.primary_concerns || '[]');
            
            totalConcerns += concerns.length;
            totalPrimaryConcerns += primaryConcerns.length;
            
            // Count concerns by category (simplified mapping)
            concerns.forEach(concernId => {
                const id = parseInt(concernId);
                if (id >= 1 && id <= 25) categoryCounts['Health']++;
                else if (id >= 26 && id <= 50) categoryCounts['Financial']++;
                else if (id >= 51 && id <= 75) categoryCounts['Social']++;
                else if (id >= 76 && id <= 100) categoryCounts['Emotional']++;
                else if (id >= 101 && id <= 125) categoryCounts['Academic']++;
                else if (id >= 126 && id <= 150) categoryCounts['Career']++;
                else if (id >= 151 && id <= 200) categoryCounts['Institutional']++;
            });
            
            // Track most recent assessment
            const assessmentDate = new Date(assessment.assessment_date);
            const now = new Date();
            const daysSince = Math.floor((now - assessmentDate) / (1000 * 60 * 60 * 24));
            if (recentAssessment === null || daysSince < minDaysSinceAssessment) {
                recentAssessment = assessment;
                minDaysSinceAssessment = daysSince;
            }
        });
        
        // Calculate metrics
        const activeCategories = Object.entries(categoryCounts).filter(([cat, count]) => count > 0);
        const concernCategories = activeCategories.length;
        const avgConcernsPerAssessment = totalConcerns / filteredAssessments.length;
        const avgPrimaryConcernsPerAssessment = totalPrimaryConcerns / filteredAssessments.length;
        
        // SIMPLIFIED: Use total concerns count as the score
        // Score is simply the total number of concerns selected across all assessments
        let attentionScore = totalConcerns;
        
        // Determine attention level based on total concerns count
        let interventionLevel = 'none';
        let urgencyMessage = 'No assessment data available';
        let needsAttention = false;
        
        if (totalConcerns >= 26) {
            interventionLevel = 'high'; // Elevated
            urgencyMessage = `⚠️ NEEDS ADDITIONAL SUPPORT - High number of concerns requiring support (${timeFilter})`;
            needsAttention = true;
        } else if (totalConcerns >= 15) {
            interventionLevel = 'moderate';
            urgencyMessage = `💭 MODERATE CONCERNS - May benefit from a interventions or additional support (${timeFilter})`;
            needsAttention = true;
        } else if (totalConcerns >= 6) {
            interventionLevel = 'low'; // Mild
            urgencyMessage = `✅ MANAGING WELL - Few concerns, appears to be handling things well (${timeFilter})`;
        } else if (totalConcerns >= 1) {
            interventionLevel = 'minimal'; // Stable
            urgencyMessage = `🌟 DOING GREAT - Very few concerns, appears to be thriving (${timeFilter})`;
        } else {
            interventionLevel = 'none';
            urgencyMessage = `No concerns reported (${timeFilter})`;
        }
        
        return {
            intervention_score: Math.round(attentionScore),
            intervention_level: interventionLevel,
            total_concerns: totalConcerns,
            primary_concerns: totalPrimaryConcerns,
            concern_categories: concernCategories,
            recent_assessment_days: minDaysSinceAssessment,
            urgency_message: urgencyMessage,
            category_breakdown: Object.fromEntries(activeCategories),
            needs_attention: needsAttention,
            avg_concerns_per_assessment: Math.round(avgConcernsPerAssessment * 10) / 10,
            avg_primary_concerns_per_assessment: Math.round(avgPrimaryConcernsPerAssessment * 10) / 10,
            assessment_count: filteredAssessments.length
        };
    }

    // Update student row with intervention data
    function updateStudentRowWithIntervention(studentRow, interventionInfo) {
        // Remove all existing attention classes
        studentRow.classList.remove('attention-elevated', 'attention-moderate', 'attention-mild', 'attention-stable', 'attention-none');
        
        if (interventionInfo && interventionInfo.intervention_data) {
            const data = interventionInfo.intervention_data;
            
            // Apply color coding based on intervention level
            let attentionClass = 'attention-none';
            
            switch (data.intervention_level) {
                case 'high':
                    attentionClass = 'attention-elevated';
                    break;
                case 'moderate':
                    attentionClass = 'attention-moderate';
                    break;
                case 'low':
                    attentionClass = 'attention-mild';
                    break;
                case 'minimal':
                    attentionClass = 'attention-stable';
                    break;
                default:
                    attentionClass = 'attention-none';
            }
            
            // Apply the attention class
            studentRow.classList.add(attentionClass);
            
            // Enhanced tooltip with more details
            const timeFilterText = currentTimeFilter === 'all' ? 'All Time' : currentTimeFilter;
            const tooltipText = `${data.urgency_message}\n\n📊 TOTAL CONCERNS: ${data.intervention_score} concerns\n⏰ Time Period: ${timeFilterText}\n📋 Concern Categories: ${data.concern_categories}\n🔴 Total Concerns: ${data.total_concerns}\n⭐ Primary Concerns: ${data.primary_concerns}\n📈 Avg Concerns/Assessment: ${data.avg_concerns_per_assessment}`;
            studentRow.setAttribute('title', tooltipText);
            studentRow.style.cursor = 'help';
            
            // Add mobile tap functionality
            addMobileTooltip(studentRow, tooltipText);
        } else {
            // No student data at all
            studentRow.classList.add('attention-none');
            studentRow.setAttribute('title', 'No assessment data available for this student');
            studentRow.style.cursor = 'help';
            
            // Add mobile tap functionality for no data
            addMobileTooltip(studentRow, 'No assessment data available for this student');
        }
    }
    
    // Add mobile tooltip functionality (only on mobile devices)
    function addMobileTooltip(studentRow, tooltipText) {
        // Only add mobile functionality on touch devices
        const isMobile = ('ontouchstart' in window) || 
                        (navigator.maxTouchPoints > 0) || 
                        /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        if (!isMobile) {
            return; // Skip mobile functionality on desktop
        }
        
        // Remove existing mobile tooltip handlers
        const existingHandler = studentRow.getAttribute('data-mobile-handler');
        if (existingHandler) {
            studentRow.removeEventListener('click', window[existingHandler]);
        }
        
        // Create unique handler function
        const handlerName = 'mobileHandler_' + Math.random().toString(36).substr(2, 9);
        window[handlerName] = function(e) {
            // Don't trigger if clicking on buttons, links, inputs, or search elements
            if (e.target.closest('button') || 
                e.target.closest('a') || 
                e.target.closest('input') || 
                e.target.closest('select') ||
                e.target.closest('.search-container') ||
                e.target.closest('.filter-container') ||
                e.target.closest('.pagination') ||
                e.target.closest('th') ||
                e.target.closest('td button')) {
                return;
            }
            
            // Only trigger on actual tap, not scroll
            if (e.type === 'touchend') {
                // Check if this was a scroll gesture by comparing touch positions
                const touch = e.changedTouches[0];
                const startTouch = studentRow.startTouch;
                if (startTouch) {
                    const deltaX = Math.abs(touch.clientX - startTouch.clientX);
                    const deltaY = Math.abs(touch.clientY - startTouch.clientY);
                    // If moved more than 10px, consider it a scroll, not a tap
                    if (deltaX > 10 || deltaY > 10) {
                        return;
                    }
                }
            }
            
            e.preventDefault();
            e.stopPropagation();
            handleMobileTooltip(e, tooltipText);
        };
        
        // Add touch start to track initial touch position
        studentRow.addEventListener('touchstart', function(e) {
            studentRow.startTouch = e.touches[0];
        }, { passive: true });
        
        // Add click and touch handlers for mobile
        studentRow.addEventListener('click', window[handlerName], { passive: false });
        studentRow.addEventListener('touchend', window[handlerName], { passive: false });
        studentRow.setAttribute('data-mobile-handler', handlerName);
    }
    
    // Handle mobile tooltip display
    function handleMobileTooltip(e, tooltipText) {
        const mobileTooltip = document.getElementById('mobileTooltip');
        
        if (!mobileTooltip) {
            console.error('Mobile tooltip element not found!');
            return;
        }
        
        const rect = e.currentTarget.getBoundingClientRect();
        
        // Set content with X button first (but don't show yet)
        mobileTooltip.innerHTML = `
            <div class="relative">
                <button onclick="closeMobileTooltip()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold hover:bg-red-600 z-10">×</button>
                <div class="pr-2">${tooltipText.replace(/\n/g, '<br>')}</div>
            </div>
        `;
        
        // Show tooltip temporarily to measure its height
        mobileTooltip.style.visibility = 'hidden';
        mobileTooltip.style.display = 'block';
        mobileTooltip.classList.add('show');
        
        // Get the tooltip height after it's rendered
        const tooltipHeight = mobileTooltip.offsetHeight;
        
        // Calculate position based on tooltip height
        let tooltipTop = rect.top - tooltipHeight - 20; // 20px gap between tooltip and row
        
        // Check if tooltip would go off-screen at the top
        if (tooltipTop < 10) {
            // Position below the row instead
            tooltipTop = rect.bottom + 20;
            // Update arrow to point up instead of down
            mobileTooltip.style.setProperty('--arrow-direction', 'up');
        } else {
            // Position above the row (default)
            mobileTooltip.style.setProperty('--arrow-direction', 'down');
        }
        
        // Position tooltip with dynamic positioning
        mobileTooltip.style.left = (rect.left + rect.width / 2) + 'px';
        mobileTooltip.style.top = tooltipTop + 'px';
        mobileTooltip.style.transform = 'translateX(-50%)';
        mobileTooltip.style.visibility = 'visible';
        
        // Hide tooltip after 10 seconds
        setTimeout(() => {
            closeMobileTooltip();
        }, 10000);
        
        // Hide on click anywhere outside
        const hideOnOutsideClick = (event) => {
            if (!mobileTooltip.contains(event.target)) {
                closeMobileTooltip();
                cleanupEventListeners();
            }
        };
        
        // Hide on scroll
        const hideOnScroll = () => {
            console.log('Scroll detected, closing tooltip');
            closeMobileTooltip();
            cleanupEventListeners();
        };
        
        // Cleanup function
        const cleanupEventListeners = () => {
            document.removeEventListener('click', hideOnOutsideClick);
            document.removeEventListener('touchend', hideOnOutsideClick);
            
            // Remove scroll listeners from all elements
            const scrollElements = [
                window,
                document,
                document.documentElement,
                document.body,
                document.querySelector('main'),
                document.querySelector('.overflow-x-auto'),
                document.querySelector('#studentsTableBody')
            ].filter(el => el);
            
            scrollElements.forEach(el => {
                el.removeEventListener('scroll', hideOnScroll);
                el.removeEventListener('touchmove', hideOnScroll);
            });
            
            console.log('Event listeners cleaned up');
        };
        
        // Add event listeners for outside clicks and scroll
        setTimeout(() => {
            document.addEventListener('click', hideOnOutsideClick);
            document.addEventListener('touchend', hideOnOutsideClick);
            
            // Simple scroll detection - listen to all scrollable elements
            const scrollElements = [
                window,
                document,
                document.documentElement,
                document.body,
                document.querySelector('main'),
                document.querySelector('.overflow-x-auto'),
                document.querySelector('#studentsTableBody')
            ].filter(el => el);
            
            scrollElements.forEach(el => {
                el.addEventListener('scroll', hideOnScroll, { passive: true });
                el.addEventListener('touchmove', hideOnScroll, { passive: true });
            });
            
            console.log('Event listeners added for scroll detection');
        }, 100);
    }
    
    // Close mobile tooltip
    function closeMobileTooltip() {
        console.log('closeMobileTooltip called');
        const mobileTooltip = document.getElementById('mobileTooltip');
        if (mobileTooltip) {
            console.log('Closing mobile tooltip');
            mobileTooltip.classList.remove('show');
            mobileTooltip.style.display = 'none';
        } else {
            console.log('Mobile tooltip element not found');
        }
    }
    
    // Make closeMobileTooltip globally accessible
    window.closeMobileTooltip = closeMobileTooltip;

    // Store all students data for sorting
    let allStudentsData = [];
    let currentPage = 1;
    const perPage = 10;

    // Fetch all students matching current filters
    async function fetchAllStudents() {
        try {
            // Get current filter parameters from URL or form
            const urlParams = new URLSearchParams(window.location.search);
            const q = urlParams.get('q') || '';
            const gradeLevel = urlParams.get('grade_level') || '';
            const section = urlParams.get('section') || '';
            
            // Build query string
            let queryString = 'fetch_all_students.php?';
            const params = [];
            if (q) params.push(`q=${encodeURIComponent(q)}`);
            if (gradeLevel) params.push(`grade_level=${encodeURIComponent(gradeLevel)}`);
            if (section) params.push(`section=${encodeURIComponent(section)}`);
            queryString += params.join('&');
            
            const response = await fetch(queryString);
            if (!response.ok) throw new Error('Failed to fetch all students');
            const data = await response.json();
            allStudentsData = data.students || [];
            return allStudentsData;
        } catch (error) {
            console.error('Error fetching all students:', error);
            return [];
        }
    }

    // Sort all students by attention priority
    function sortAllStudentsByIntervention(students) {
        return students.sort((a, b) => {
            const studentA = interventionData.find(s => s.username === a.username);
            const studentB = interventionData.find(s => s.username === b.username);
            
            // Calculate filtered attention data for comparison
            const filteredDataA = studentA ? calculateFilteredAttentionData(studentA, currentTimeFilter) : { intervention_score: 0 };
            const filteredDataB = studentB ? calculateFilteredAttentionData(studentB, currentTimeFilter) : { intervention_score: 0 };
            
            return filteredDataB.intervention_score - filteredDataA.intervention_score; // Highest attention score first (most suffering first)
        });
    }

    // Render students for current page
    function renderStudentsPage(students, page) {
        const tbody = document.getElementById('studentsTableBody');
        const startIndex = (page - 1) * perPage;
        const endIndex = startIndex + perPage;
        const pageStudents = students.slice(startIndex, endIndex);
        
        // Clear existing rows
        tbody.innerHTML = '';
        
        // Create rows for current page
        pageStudents.forEach(student => {
            const row = document.createElement('tr');
            row.className = 'hover:bg-blue-50 student-row';
            row.setAttribute('data-username', student.username);
            
            const fullName = `${student.last_name}, ${student.first_name}`;
            const gradeSection = `${student.grade_level || ''}${(student.grade_level && student.section) ? ' - ' : ''}${student.section || ''}`;
            
            row.innerHTML = `
                <td class="p-3">
                    <button class="text-blue-700 hover:underline student-profile-btn" data-username="${student.username}" data-fullname="${student.first_name} ${student.last_name}">
                        ${fullName}
                    </button>
                </td>
                <td class="p-3">${student.username}</td>
                <td class="p-3">${gradeSection}</td>
                <td class="p-3">
                    <button class="bg-blue-600 text-white px-3 py-1 rounded text-xs mr-2 mood-btn" data-username="${student.username}" data-fullname="${student.first_name} ${student.last_name}">Mood Tracking</button>
                    <button class="bg-purple-600 text-white px-3 py-1 rounded text-xs assess-btn" data-username="${student.username}" data-fullname="${student.first_name} ${student.last_name}">Self Assessment</button>
                </td>
            `;
            
            tbody.appendChild(row);
        });
        
        // Re-attach event listeners
        attachEventListeners();
        
        // Update pagination
        updatePagination(students.length, page);
        
        // Update student rows with intervention data
        setTimeout(() => {
            updateAllStudentRows();
        }, 100);
    }

    // Attach event listeners to new rows
    function attachEventListeners() {
        // Profile buttons
        document.querySelectorAll('.student-profile-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const username = btn.getAttribute('data-username');
                const fullName = btn.getAttribute('data-fullname');
                document.getElementById('studentProfileTitle').textContent = fullName;
                const info = document.getElementById('studentBasicInfo');
                document.getElementById('studentProfileModal').classList.remove('hidden');
                info.innerHTML = '<div class="text-gray-600">Loading profile...</div>';
                try {
                    const res = await fetch(`get_user.php?username=${encodeURIComponent(username)}`);
                    if (res.ok) {
                        const data = await res.json();
                        const u = data.user || {};
                        info.innerHTML = `
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div><span class="text-gray-500">Username:</span> <span class="font-semibold text-blue-900">${u.username || username}</span></div>
                                <div><span class="text-gray-500">Name:</span> <span class="font-semibold text-blue-900">${fullName}</span></div>
                                <div><span class="text-gray-500">Email:</span> <span class="font-semibold text-blue-900">${u.email || '-'}</span></div>
                                <div><span class="text-gray-500">Grade & Section:</span> <span class="font-semibold text-blue-900">${[u.grade_level, u.section].filter(Boolean).join(' - ') || '-'}</span></div>
                            </div>
                            <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <p class="text-sm text-gray-600 sm:flex-1">Need to reach out? Send a gentle reminder encouraging this student to book a counseling session.</p>
                                <button 
                                    class="request-appointment-btn inline-flex items-center justify-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-md shadow"
                                    data-username="${u.username || username}"
                                    data-fullname="${fullName}"
                                >
                                    <i class="fas fa-calendar-alt mr-2"></i> Recommend for Appointment
                                </button>
                            </div>`;
                        const requestBtn = info.querySelector('.request-appointment-btn');
                        if (requestBtn) {
                            requestBtn.addEventListener('click', async () => {
                                const { isConfirmed, value } = await Swal.fire({
                                    title: 'Send Appointment Recommendation?',
                                    html: `
                                        <p style="margin-bottom: 15px;">We will notify ${fullName} to schedule a counseling session.</p>
                                        <label for="appointment-message-2" style="display: block; margin-bottom: 8px; font-weight: 500;">Add a message (optional):</label>
                                        <textarea 
                                            id="appointment-message-2" 
                                            class="swal2-textarea" 
                                            placeholder="e.g., Hi, are you available this day ___ at this time slot ___?"
                                            style="width: 100%; max-width: 100%; height: 100px; padding: 10px; margin: 0; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; resize: none; overflow-y: auto; overflow-x: hidden; box-sizing: border-box; word-wrap: break-word;"
                                        ></textarea>
                                    `,
                                    icon: 'question',
                                    showCancelButton: true,
                                    confirmButtonText: 'Send Recommendation',
                                    cancelButtonText: 'Cancel',
                                    confirmButtonColor: '#6b21a8',
                                    focusConfirm: false,
                                    preConfirm: () => {
                                        const message = document.getElementById('appointment-message-2').value.trim();
                                        return message || null;
                                    }
                                });
                                if (!isConfirmed) return;
                                requestBtn.disabled = true;
                                requestBtn.classList.add('opacity-70', 'cursor-not-allowed');
                                try {
                                    const response = await fetch('create_appointment_nudge.php', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-Requested-With': 'XMLHttpRequest'
                                        },
                                        body: JSON.stringify({ 
                                            student_username: username,
                                            message: value || ''
                                        })
                                    });
                                    const data = await response.json();
                                    if (data.success) {
                                        await Swal.fire('Sent!', data.message || 'The student has been notified.', 'success');
                                    } else {
                                        requestBtn.disabled = false;
                                        requestBtn.classList.remove('opacity-70', 'cursor-not-allowed');
                                        Swal.fire('Oops', data.message || 'Unable to send request right now.', 'error');
                                    }
                                } catch (error) {
                                    requestBtn.disabled = false;
                                    requestBtn.classList.remove('opacity-70', 'cursor-not-allowed');
                                    Swal.fire('Error', 'A network error occurred. Please try again.', 'error');
                                }
                            });
                        }
                    } else {
                        info.textContent = 'Profile details unavailable.';
                    }
                } catch(e) {
                    info.textContent = 'Profile details unavailable.';
                }
            });
        });
        
        // Mood buttons
        document.querySelectorAll('.mood-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const username = btn.getAttribute('data-username');
                const fullName = btn.getAttribute('data-fullname');
                await openMoodModalForUser(username, fullName);
            });
        });
        
        // Assessment buttons
        document.querySelectorAll('.assess-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const username = btn.getAttribute('data-username');
                const fullName = btn.getAttribute('data-fullname');
                await openAssessmentModalForUser(username, fullName);
            });
        });
    }

    // Update pagination controls
    function updatePagination(totalStudents, page) {
        const totalPages = Math.ceil(totalStudents / perPage);
        let paginationContainer = document.querySelector('.mt-6.flex.flex-col.items-center');
        
        // Create container if it doesn't exist
        if (!paginationContainer) {
            const tableContainer = document.querySelector('.bg-white.rounded-xl.shadow');
            if (tableContainer) {
                paginationContainer = document.createElement('div');
                paginationContainer.className = 'mt-6 flex flex-col items-center';
                tableContainer.appendChild(paginationContainer);
            } else {
                return;
            }
        }
        
        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }
        
        let html = `
            <div class="text-sm text-gray-600 mb-3">Showing page ${page} of ${totalPages} (${totalStudents} students)</div>
            <nav class="flex items-center gap-2">
        `;
        
        // Previous button
        html += `<button class="px-3 py-1 border rounded ${page <= 1 ? 'opacity-50 pointer-events-none' : ''}" onclick="goToPage(${page - 1})">Prev</button>`;
        
        // Page numbers
        const startPage = Math.max(1, page - 2);
        const endPage = Math.min(totalPages, page + 2);
        for (let p = startPage; p <= endPage; p++) {
            html += `<button class="px-3 py-1 border rounded ${p === page ? 'bg-blue-600 text-white border-blue-600' : ''}" onclick="goToPage(${p})">${p}</button>`;
        }
        
        // Next button
        html += `<button class="px-3 py-1 border rounded ${page >= totalPages ? 'opacity-50 pointer-events-none' : ''}" onclick="goToPage(${page + 1})">Next</button>`;
        
        html += '</nav>';
        paginationContainer.innerHTML = html;
    }

    // Go to specific page
    window.goToPage = function(page) {
        if (isInterventionMode && allStudentsData.length > 0) {
            currentPage = page;
            renderStudentsPage(allStudentsData, page);
        }
    };

    // Toggle intervention mode
    async function toggleInterventionMode() {
        isInterventionMode = !isInterventionMode;
        
        if (isInterventionMode) {
            // Show loading indicator
            const tbody = document.getElementById('studentsTableBody');
            tbody.innerHTML = '<tr><td colspan="4" class="p-4 text-center">Loading and sorting all students...</td></tr>';
            
            // Fetch all students
            const students = await fetchAllStudents();
            
            // Sort all students by attention priority
            const sortedStudents = sortAllStudentsByIntervention(students);
            allStudentsData = sortedStudents;
            
            // Reset to page 1 and render
            currentPage = 1;
            renderStudentsPage(allStudentsData, 1);
        } else {
            // Reset to original order
            location.reload();
        }
    }

    // Update all student rows with filtered attention data
    function updateAllStudentRows() {
        console.log('updateAllStudentRows called');
        console.log('interventionData length:', interventionData.length);
        console.log('currentTimeFilter:', currentTimeFilter);
        
        // Count attention levels for statistics (ALL students, filtered by current time period)
        const attentionCounts = {
            elevated: 0,
            moderate: 0,
            mild: 0,
            stable: 0,
            none: 0
        };
        
        // Calculate statistics for ALL students using the CURRENT time filter
        interventionData.forEach(student => {
            if (student && student.assessments && student.assessments.length > 0) {
                // Use current time filter for statistics
                const filteredData = calculateFilteredAttentionData(student, currentTimeFilter);
                
                // Count attention level (map old terms to new terms)
                const level = filteredData.intervention_level;
                if (level === 'high') {
                    attentionCounts.elevated++;
                } else if (level === 'moderate') {
                    attentionCounts.moderate++;
                } else if (level === 'low') {
                    attentionCounts.mild++;
                } else if (level === 'minimal') {
                    attentionCounts.stable++;
                } else {
                    attentionCounts.none++;
                }
            } else {
                // No student data or no assessments
                attentionCounts.none++;
            }
        });
        
        // Update only the visible student rows on current page
        document.querySelectorAll('.student-row').forEach((row, index) => {
            const username = row.getAttribute('data-username');
            const student = interventionData.find(s => s.username === username);
            
            console.log(`Row ${index}: ${username} - Found:`, !!student);
            if (student) {
                console.log(`Student ${username} has ${student.assessments ? student.assessments.length : 0} assessments`);
            }
            
            if (student && student.assessments && student.assessments.length > 0) {
                // Calculate filtered attention data based on current time filter
                const filteredData = calculateFilteredAttentionData(student, currentTimeFilter);
                console.log(`Filtered data for ${username}:`, filteredData);
                
                const studentWithFilteredData = {
                    ...student,
                    intervention_data: filteredData
                };
                updateStudentRowWithIntervention(row, studentWithFilteredData);
            } else {
                // No student data or no assessments
                updateStudentRowWithIntervention(row, null);
            }
        });
        
        
        // Update statistics display with ALL students data
        updateAttentionStatistics(attentionCounts);
    }
    
    // Update attention statistics display
    function updateAttentionStatistics(counts) {
        document.getElementById('elevatedCount').textContent = counts.elevated;
        document.getElementById('moderateCount').textContent = counts.moderate;
        document.getElementById('mildCount').textContent = counts.mild;
        document.getElementById('stableCount').textContent = counts.stable;
        document.getElementById('noDataCount').textContent = counts.none;
        
        // Update time period display - statistics show current time filter
        const timePeriodText = currentTimeFilter === 'all' ? 'All Time' : 
                              currentTimeFilter === 'today' ? 'Today' :
                              currentTimeFilter === '7days' ? 'Last 7 Days' :
                              currentTimeFilter === '30days' ? 'Last 30 Days' :
                              currentTimeFilter === '90days' ? 'Last 90 Days' : currentTimeFilter;
        document.getElementById('statsTimePeriod').textContent = timePeriodText;
        
        // Show the statistics panel
        document.getElementById('attentionStats').classList.remove('hidden');
    }

    // Initialize attention priority system
    async function initializeInterventionSystem() {
        console.log('Initializing attention priority system...');
        await loadInterventionData();

        console.log('Attention priority data length:', interventionData.length);
        console.log('Student rows found:', document.querySelectorAll('.student-row').length);
        
        // Log all usernames from HTML
        const htmlUsernames = Array.from(document.querySelectorAll('.student-row')).map(row => row.getAttribute('data-username'));
        console.log('Usernames in HTML:', htmlUsernames);
        console.log('First few data usernames:', interventionData.slice(0, 5).map(s => s.username));

        // Update all student rows with attention priority data
        updateAllStudentRows();

        // Add event listener for toggle
        document.getElementById('interventionToggle').addEventListener('change', toggleInterventionMode);
        
        // Add event listener for time filter
        document.getElementById('timeFilter').addEventListener('change', async function() {
            currentTimeFilter = this.value;
            console.log('Time filter changed to:', currentTimeFilter);
            if (isInterventionMode) {
                // Re-sort all students with new time filter
                const sortedStudents = sortAllStudentsByIntervention([...allStudentsData]);
                allStudentsData = sortedStudents;
                currentPage = 1;
                renderStudentsPage(allStudentsData, 1);
            } else {
                updateAllStudentRows();
            }
        });
        
        // Force update all rows one more time to ensure tooltips are set
        setTimeout(() => {
            console.log('Force updating all rows...');
            updateAllStudentRows();
        }, 100);
    }

    // Auto-submit form when dropdown filters change
    document.addEventListener('DOMContentLoaded', function() {
        const autoSubmitElements = document.querySelectorAll('.auto-submit');
        autoSubmitElements.forEach(element => {
            element.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });

        // Test if JavaScript is working
        console.log('DOMContentLoaded - JavaScript is working!');
        
        // Initialize attention priority system
        try {
            console.log('About to call initializeInterventionSystem...');
            initializeInterventionSystem();
            console.log('initializeInterventionSystem called successfully');
        } catch (error) {
            console.error('Error calling initializeInterventionSystem:', error);
        }
    });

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


