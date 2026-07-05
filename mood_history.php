<?php
require_once 'includes.php';

if (empty($_SESSION['username'])) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        http_response_code(401);
        die(json_encode(['error' => 'User not authenticated']));
    }
    header("Location: landing.php");
    exit;
}

$username = $_SESSION['username'];
$filter = $_GET['filter'] ?? 'all';

// Database query with grouping for week filter (matching mood_graphs.php)
if ($filter === 'week') {
    // For week filter, group by date like mood_graphs.php
    $sql = "SELECT DATE(entry_date) as date_group, 
            AVG(mood_level) as avg_mood,
            COUNT(*) as entry_count,
            GROUP_CONCAT(id ORDER BY entry_date DESC) as entry_ids
            FROM mood_entries 
            WHERE username = ? AND entry_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(entry_date)
            ORDER BY date_group DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $grouped_entries = $result->fetch_all(MYSQLI_ASSOC);
    
    // Get individual entries for display
    $entry_ids = [];
    foreach ($grouped_entries as $group) {
        $ids = explode(',', $group['entry_ids']);
        $entry_ids = array_merge($entry_ids, $ids);
    }
    
    if (!empty($entry_ids)) {
        $placeholders = str_repeat('?,', count($entry_ids) - 1) . '?';
        $sql = "SELECT * FROM mood_entries WHERE id IN ($placeholders) ORDER BY entry_date DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(str_repeat('i', count($entry_ids)), ...$entry_ids);
        $stmt->execute();
        $result = $stmt->get_result();
        $entries = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        $entries = [];
    }
} else {
    // For other filters, use the original logic
    $sql = "SELECT * FROM mood_entries WHERE username = ?";
    switch ($filter) {
        case 'day': $sql .= " AND DATE(entry_date) = CURDATE()"; break;
        case 'month': $sql .= " AND MONTH(entry_date) = MONTH(CURDATE()) AND YEAR(entry_date) = YEAR(CURDATE())"; break;
    }
    $sql .= " ORDER BY entry_date DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $entries = $result->fetch_all(MYSQLI_ASSOC);
}

// Mood data for initial page load
$moodData = [
    'names' => [5 => 'Happy', 3 => 'Sad', 2 => 'Anxious', 1 => 'Angry', 4 => 'Neutral'],
    'colors' => [5 => 'bg-green-100', 3 => 'bg-blue-100', 2 => 'bg-yellow-100', 1 => 'bg-red-100', 4 => 'bg-gray-100'],
    'icons' => [5 => 'fa-smile', 3 => 'fa-sad-tear', 2 => 'fa-flushed', 1 => 'fa-angry', 4 => 'fa-meh'],
    'textColors' => [5 => 'text-green-500', 3 => 'text-blue-500', 2 => 'text-yellow-500', 1 => 'text-red-500', 4 => 'text-gray-500']
];

// If AJAX request, return JSON
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode([
        'entries' => $entries,
        'count' => count($entries),
        'moodData' => $moodData
    ]);
    exit;
}

$title = "Mood History | TheraCare";
ob_start();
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
    <!-- External CSS -->
    <link href="styles.css" rel="stylesheet"/>
    <style>
        /* Add this to remove any default margins or padding */
    </style>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen m-0 p-0">

 <!-- Floating username icon -->

<!-- Full page layout wrapper -->
<div class="flex min-h-screen">
    <!-- Sidebar -->
<aside id="sidebar" class="w-64 bg-blue-900 text-white lg:fixed lg:top-0 lg:left-0 lg:h-screen overflow-y-auto 
    fixed inset-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 z-50">        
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
    <div class="flex-1 lg:ml-0 ml-0 w-full">

        <!-- Mobile Hamburger Button (Visible only on small screens) -->
        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 
                    backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>

        <!-- Main content -->
        <main class="flex flex-col w-full p-0">
            <!-- Top image -->
            <div class="flex justify-center border-b border-gray-300">
                <img alt="Journal banner" class="w-full object-cover" src="Journal.png" style="height: 300px;">
            </div>
            <div class="ml-0 md:ml-64 p-6 flex-grow">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-start mb-8">
            <h1 class="text-3xl font-bold text-blue-900">Mood History</h1>
            <div class="flex space-x-2 ml-4 mt-8">
                <button id="refreshButton" class="bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-md">
                    <i class="fas fa-sync-alt"></i>
                </button>
                <div class="relative">
                    <button id="filterDropdown" class="flex items-center space-x-1 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-md">
                        <span>Filter</span>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    <div id="dropdownMenu" class="hidden absolute right-0 mt-1 w-40 bg-white rounded-md shadow-lg z-10">
                        <button data-filter="day" class="block w-full text-left px-4 py-2 hover:bg-gray-100">Today</button>
                        <button data-filter="week" class="block w-full text-left px-4 py-2 hover:bg-gray-100">This Week</button>
                        <button data-filter="month" class="block w-full text-left px-4 py-2 hover:bg-gray-100">This Month</button>
                        <button data-filter="all" class="block w-full text-left px-4 py-2 hover:bg-gray-100">All Time</button>
                    </div>
                </div>
                <button onclick="window.location.href='mood_tracker.php'" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Back
                </button>
            </div>
        </div>

        <div id="moodTableContainer" class="bg-white rounded-xl shadow-lg p-6">
            <?php if (empty($entries)): ?>
                <p class="text-gray-600">No mood entries found.</p>
            <?php else: ?>
                <div class="overflow-x-auto max-h-96"> 
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="py-3 px-4 text-left">Date</th>
                                <th class="py-3 px-4 text-left">Mood</th>
                                <th class="py-3 px-4 text-left">Notes</th>
                                <th class="py-3 px-4 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200" id="moodTableBody">
                            <?php foreach ($entries as $entry): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4"><?= date('M j, Y g:i a', strtotime($entry['entry_date'])) ?></td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $moodData['colors'][$entry['mood_level']] ?> <?= $moodData['textColors'][$entry['mood_level']] ?>">
                                        <i class="fas <?= $moodData['icons'][$entry['mood_level']] ?> mr-2"></i>
                                        <?= $moodData['names'][$entry['mood_level']] ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 max-w-xs truncate"><?= htmlspecialchars($entry['notes']) ?></td>
                                <td class="py-3 px-4">
                                    <button onclick="showMoodDetail(<?= $entry['id'] ?>)" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 text-sm text-gray-600" id="entryCount">
                    Showing <?= count($entries) ?> entries
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Mood Detail Modal -->
<div id="moodDetailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold">Mood Details</h3>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="space-y-4">
            <div class="text-center">
                <i id="modalMoodIcon" class="fas text-4xl mb-2"></i>
                <h4 id="modalMood" class="text-2xl font-medium"></h4>
            </div>
            <div>
                <p class="text-sm text-gray-500">Date</p>
                <p id="modalDate" class="font-medium"></p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Notes</p>
                <p id="modalNotes" class="font-medium whitespace-pre-line"></p>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <button onclick="closeModal()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Close
            </button>
        </div>
    </div>
</div>
           
        </main>
    </div>
</div>

<!-- External JavaScript -->
<script>


                                // Define moodData globally for use in functions
const moodData = <?= json_encode($moodData) ?>;

// Toggle dropdown menu
const filterButton = document.getElementById('filterDropdown');
const dropdownMenu = document.getElementById('dropdownMenu');

filterButton.addEventListener('click', function(e) {
    e.preventDefault();
    dropdownMenu.classList.toggle('hidden');
});

// Close dropdown if clicked outside
document.addEventListener('click', function(e) {
    if (!filterButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownMenu.classList.add('hidden');
    }
});

// Filter buttons logic
document.querySelectorAll('[data-filter]').forEach(button => {
    button.addEventListener('click', function() {
        let filter = this.getAttribute('data-filter');
        window.location.href = `mood_history.php?filter=${filter}`;
    });
});

// Refresh button logic
document.getElementById('refreshButton').addEventListener('click', function() {
    let filter = new URLSearchParams(window.location.search).get('filter') || 'all';
    window.location.href = `mood_history.php?filter=${filter}`;
});

// Show Mood Details in Modal
function showMoodDetail(entryId) {
    fetch(`showmood.php?id=${entryId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                console.error('Error:', data.error);
                alert('Error loading mood details: ' + data.error);
                return;
            }

            // Update modal with mood details
            document.getElementById('modalMood').textContent = moodData.names[data.mood_level];
            document.getElementById('modalDate').textContent = new Date(data.entry_date).toLocaleString();
            document.getElementById('modalNotes').textContent = data.notes || 'No notes provided';

            // Update mood icon
            const moodIcon = document.getElementById('modalMoodIcon');
            moodIcon.className = `fas ${moodData.icons[data.mood_level]} text-4xl mb-2 ${moodData.textColors[data.mood_level]}`;

            // Show modal
            document.getElementById('moodDetailModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error loading mood details:', error);
            alert('Error loading mood details. Please try again.');
        });
}

function closeModal() {
    document.getElementById('moodDetailModal').classList.add('hidden');
}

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
