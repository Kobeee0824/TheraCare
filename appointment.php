<?php
session_start();
require_once __DIR__ . '/config.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>Appointments - TheraCare</title>

    <!-- CDN Links (CSS) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link href="styles.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen m-0 p-0">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-blue-900 text-white lg:fixed lg:top-0 lg:left-0 lg:h-screen overflow-y-auto fixed inset-y-0 left-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 z-50">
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
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="logout.php">
                <lord-icon src="https://cdn.lordicon.com/gwvmctbb.json" trigger="hover" stroke="bold" colors="primary:#ffffff,secondary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Logout</span>
            </a>
        </nav>
        <button id="closeSidebarBtn" class="lg:hidden absolute top-0 right-0 p-4 text-white">
            <i class="fas fa-times"></i>
        </button>
    </aside>

    <!-- Mobile Hamburger Button (Visible only on small screens) -->
    <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
        <i class="fas fa-arrow-right"></i>
    </button>

    <!-- Main content -->
    <main class="flex flex-col w-full p-6 lg:ml-64 ml-0"> <!-- Added lg:ml-64 to adjust content width for larger screens -->
        <h2 class="text-2xl font-bold mb-4">Appointments</h2>

        <div class="flex flex-col md:flex-row gap-4 items-start relative">
            <!-- Calendar Input -->
            <input type="text" id="datepickerInput" placeholder="Select a date"
                   class="border px-4 py-2 rounded w-64 cursor-pointer" readonly />

            <!-- Time Slot Dropdown -->
            <select id="timeSlotSelect" class="border px-4 py-2 rounded w-64">
                <option value="">Select a time slot</option>
            </select>

            <!-- Reason Dropdown -->
            <select id="reasonSelect" class="border px-4 py-2 rounded w-64" required>
                <option value="">Select a reason</option>
                <option value="Anxiety">Anxiety</option>
                <option value="Depression">Depression</option>
                <option value="Stress Management">Stress Management</option>
                <option value="Relationship Issues">Relationship Issues</option>
                <option value="Career Counseling">Career Counseling</option>
                <option value="Self-Esteem">Self-Esteem</option>
                <option value="Others">Others</option>
            </select>

            <!-- Book Now Button -->
            <button id="bookNowBtn" class="bg-blue-500 text-white px-4 py-2 rounded ml-4 hover:bg-blue-600">
                Book Now
            </button>
        </div>

        <!-- Filters and Sort -->
        <div class="mt-4 mb-4 flex flex-col md:flex-row gap-4 justify-between items-start md:items-center">
            <!-- Status Filter -->
            <div class="flex items-center space-x-2">
                <label for="statusFilter" class="text-sm font-medium text-gray-700">Filter by Status:</label>
                <select id="statusFilter" class="border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all" <?php echo (!isset($_GET['status']) || $_GET['status'] === 'all') ? 'selected' : ''; ?>>All Bookings</option>
                    <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="accepted" <?php echo (isset($_GET['status']) && $_GET['status'] === 'accepted') ? 'selected' : ''; ?>>Accepted</option>
                    <option value="completed" <?php echo (isset($_GET['status']) && $_GET['status'] === 'completed') ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo (isset($_GET['status']) && $_GET['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                    <option value="rejected" <?php echo (isset($_GET['status']) && $_GET['status'] === 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                </select>
            </div>
            
            <!-- Sort Filter -->
            <div class="flex items-center space-x-2">
                <label for="sortSelect" class="text-sm font-medium text-gray-700">Sort by:</label>
                <select id="sortSelect" class="border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="dateCreated_desc" <?php echo ($sort === 'dateCreated_desc') ? 'selected' : ''; ?>>Date and Time Requested (Newest First)</option>
                    <option value="dateCreated_asc" <?php echo ($sort === 'dateCreated_asc') ? 'selected' : ''; ?>>Date and Time Requested (Oldest First)</option>
                    <option value="datepicked_desc" <?php echo ($sort === 'datepicked_desc') ? 'selected' : ''; ?>>Date of Appointment (Newest First)</option>
                    <option value="datepicked_asc" <?php echo ($sort === 'datepicked_asc') ? 'selected' : ''; ?>>Date of Appointment (Oldest First)</option>
                </select>
            </div>
        </div>

        <!-- Calendar Container -->
        <div id="calendarContainer" class="absolute mt-16 bg-white border rounded-lg shadow-lg z-50 hidden">
            <div class="calendar-container bg-white rounded-xl p-6 shadow-md w-full max-w-3xl mx-auto">
                <div class="calendar-header flex justify-between items-center mb-4">
                    <button id="prevMonth" class="px-4 py-2 text-white rounded-full hover:bg-blue-600 bg-blue-500 text-2xl">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <h2 id="monthYear" class="text-xl font-bold text-blue-900"></h2>
                    <button id="nextMonth" class="px-4 py-2 text-white rounded-full hover:bg-blue-600 bg-blue-500 text-2xl">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                <div class="grid grid-cols-7 gap-1 text-center font-semibold text-gray-700">
                    <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                </div>
                <div id="calendarDays" class="grid grid-cols-7 gap-1 mt-2 text-center text-gray-800"></div>
            </div>
        </div>

        <!-- Booking Table -->
        <div class="mt-6 overflow-x-auto bg-white border rounded-lg shadow-lg p-4">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-blue-100 text-blue-900">
                        <th class="px-4 py-2 text-left">Date and Time Requested</th>
                        <th class="px-4 py-2 text-left">Status of the Booking</th>
                        <th class="px-4 py-2 text-left">Date of Appointment</th>
                        <th class="px-4 py-2 text-left">Timeslot</th>
                        <th class="px-4 py-2 text-left">Reason</th>
                        <th class="px-4 py-2 text-left">Remarks</th>
                        <th class="px-4 py-2 text-left">Action</th>
                        <th class="px-4 py-2 text-left">Diagnosis</th>
                    </tr>
                </thead>
                <tbody id="bookingTableBody">
                    <!-- PHP Booking Data Loop -->
                   <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$servername = DB_HOST; 
$db_username = DB_USERNAME; 
$password = DB_PASSWORD; 
$dbname = DB_NAME; 

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $db_username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get parameters from URL
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'dateCreated_desc';
    $status = isset($_GET['status']) ? $_GET['status'] : 'all';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $perPage = 10; // Number of records per page
    
    // Validate and set sort order
    $allowedSorts = ['dateCreated_desc', 'dateCreated_asc', 'datepicked_desc', 'datepicked_asc'];
    if (!in_array($sort, $allowedSorts)) {
        $sort = 'dateCreated_desc';
    }
    
    // Parse sort parameter and validate field names
    list($sortField, $sortOrder) = explode('_', $sort);
    $sortOrder = strtoupper($sortOrder);
    
    // Validate sort field to prevent SQL injection
    $allowedFields = ['dateCreated', 'datepicked'];
    if (!in_array($sortField, $allowedFields)) {
        $sortField = 'dateCreated';
        $sortOrder = 'DESC';
    }
    
    // Build WHERE clause for status filtering
    $whereClause = "WHERE a.username = ?";
    $params = [$_SESSION['username']];
    
    if ($status !== 'all') {
        $whereClause .= " AND LOWER(a.status) = ?";
        $params[] = strtolower($status);
    }
    
    // Get total count for pagination
    $countStmt = $pdo->prepare("
        SELECT COUNT(*) as total
        FROM appointments_tbl a
        LEFT JOIN users c ON a.accepted_by = c.username
        LEFT JOIN users u ON a.username = u.username
        $whereClause
    ");
    $countStmt->execute($params);
    $totalRecords = $countStmt->fetch()['total'];
    $totalPages = ceil($totalRecords / $perPage);
    
    // Calculate offset for pagination
    $offset = ($page - 1) * $perPage;
    
    // JOIN twice to get student and counselor full names with pagination
    $stmt = $pdo->prepare("
        SELECT a.*, 
               c.first_name AS counselor_fname, 
               c.last_name AS counselor_lname, 
               u.first_name AS student_fname, 
               u.last_name AS student_lname
        FROM appointments_tbl a
        LEFT JOIN users c ON a.accepted_by = c.username
        LEFT JOIN users u ON a.username = u.username
        $whereClause
        ORDER BY a.$sortField $sortOrder
        LIMIT $perPage OFFSET $offset
    ");
    $stmt->execute($params);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($bookings as $booking) {
        echo "<tr>";
        echo "<td class='px-4 py-2'>" . htmlspecialchars($booking['dateCreated']) . "</td>";
        echo "<td class='px-4 py-2'>" . htmlspecialchars($booking['status']) . " <br><small>(" . htmlspecialchars($booking['dateUpdated']) . ")</small> </td>";
        echo "<td class='px-4 py-2'>" . htmlspecialchars($booking['datepicked']) . "</td>";
        echo "<td class='px-4 py-2'>" . htmlspecialchars($booking['timeslot']) . "</td>";
        echo "<td class='px-4 py-2'>" . htmlspecialchars($booking['reason']) . "</td>";

        $remarks = "";
        $buttons = "";
        $diagnosisButton = "";

        if (strtolower($booking['status']) === 'accepted' || strtolower($booking['status']) === 'completed') {
    $remarks = "Appointment " . strtolower($booking['status']) . " by: " . htmlspecialchars($booking['counselor_fname'] . " " . $booking['counselor_lname']);

    // Show appropriate buttons based on status
    if (strtolower($booking['status']) === 'accepted') {
        $buttons = "<button 
            class='callslip-btn bg-blue-500 text-white px-2 py-1 rounded'
            data-student='" . htmlspecialchars($booking['student_fname'] . " " . $booking['student_lname']) . "'
            data-date='" . htmlspecialchars($booking['datepicked']) . "'
            data-timeslot='" . htmlspecialchars($booking['timeslot']) . "'
            data-counselor='" . htmlspecialchars($booking['counselor_fname'] . " " . $booking['counselor_lname']) . "'
          >Call Slip</button>";
    } elseif (strtolower($booking['status']) === 'completed') {
        $buttons = "<button 
            class='excuseslip-btn bg-green-500 text-white px-2 py-1 rounded'
            data-student='" . htmlspecialchars($booking['student_fname'] . " " . $booking['student_lname']) . "'
            data-date='" . htmlspecialchars($booking['datepicked']) . "'
            data-timeslot='" . htmlspecialchars($booking['timeslot']) . "'
            data-counselor='" . htmlspecialchars($booking['counselor_fname'] . " " . $booking['counselor_lname']) . "'
            data-notes='" . htmlspecialchars($booking['diagnosis_notes'] ?? '') . "'
          >Excuse Slip</button>";
    } else {
        $buttons = "";
    }
    
    // Add View Diagnosis button if there are notes (for both 'accepted' and 'completed' statuses)
    if (!empty($booking['diagnosis_notes'])) {
        $diagnosisButton = "<button 
            class='view-diagnosis-btn bg-purple-500 text-white px-2 py-1 rounded'
            data-notes='" . htmlspecialchars($booking['diagnosis_notes']) . "'
            data-counselor='" . htmlspecialchars($booking['counselor_fname'] . " " . $booking['counselor_lname']) . "'
            data-followup='" . (!empty($booking['recommend_followup']) ? '1' : '0') . "'
        >View Diagnosis</button>";
    } else {
        $diagnosisButton = "<span class='text-gray-500'>No diagnosis yet</span>";
    }
} elseif (strtolower($booking['status']) === 'pending') {
            $remarks = "Refresh for updates";
            $buttons = "<button class='cancel-btn bg-red-500 text-white px-2 py-1 rounded' data-id='" . $booking['id'] . "'>Cancel</button>";
            $diagnosisButton = "<span class='text-gray-500'>N/A</span>";
        } elseif (strtolower($booking['status']) === 'rejected') {
            $remarks = htmlspecialchars($booking['rejection_reason']);
            $diagnosisButton = "<span class='text-gray-500'>N/A</span>";
        } elseif (strtolower($booking['status']) === 'cancelled') {
            // Check if it was cancelled by consultant (has cancellation_reason) or by student (no cancellation_reason)
            if (!empty($booking['cancellation_reason'])) {
                $remarks = "Cancelled by consultant: " . htmlspecialchars($booking['cancellation_reason']);
            } else {
                $remarks = "Cancelled by student";
            }
            $diagnosisButton = "<span class='text-gray-500'>N/A</span>";
        } else {
            $remarks = "N/A";
            $diagnosisButton = "<span class='text-gray-500'>N/A</span>";
        }

        echo "<td class='px-4 py-2'>" . $remarks . "</td>";
        echo "<td class='px-4 py-2'>" . $buttons . "</td>";
        echo "<td class='px-4 py-2'>" . $diagnosisButton . "</td>";
        echo "</tr>";
    }

} catch (PDOException $e) {
    echo "<tr><td colspan='8' class='text-red-500'>Error: " . $e->getMessage() . "</td></tr>";
}
?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Controls -->
        <?php if ($totalPages > 1): ?>
        <div class="mt-6 flex justify-center items-center space-x-2">
            <!-- Previous Button -->
            <?php if ($page > 1): ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" 
                   class="px-3 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            <?php else: ?>
                <span class="px-3 py-2 bg-gray-300 text-gray-500 rounded-md cursor-not-allowed">
                    <i class="fas fa-chevron-left"></i> Previous
                </span>
            <?php endif; ?>
            
            <!-- Page Numbers -->
            <div class="flex space-x-1">
                <?php
                $startPage = max(1, $page - 2);
                $endPage = min($totalPages, $page + 2);
                
                for ($i = $startPage; $i <= $endPage; $i++):
                ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                       class="px-3 py-2 rounded-md <?php echo $i === $page ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?> transition">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
            
            <!-- Next Button -->
            <?php if ($page < $totalPages): ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" 
                   class="px-3 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            <?php else: ?>
                <span class="px-3 py-2 bg-gray-300 text-gray-500 rounded-md cursor-not-allowed">
                    Next <i class="fas fa-chevron-right"></i>
                </span>
            <?php endif; ?>
        </div>
        
        <!-- Pagination Info -->
        <div class="mt-2 text-center text-sm text-gray-600">
            Showing <?php echo (($page - 1) * $perPage) + 1; ?> to <?php echo min($page * $perPage, $totalRecords); ?> 
            of <?php echo $totalRecords; ?> appointments
        </div>
        <?php endif; ?>
    </main>
</div>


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

document.addEventListener('DOMContentLoaded', () => {
    // Handle status filter change
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            const selectedStatus = this.value;
            const currentUrl = new URL(window.location);
            currentUrl.searchParams.set('status', selectedStatus);
            currentUrl.searchParams.set('page', '1'); // Reset to first page when filtering
            window.location.href = currentUrl.toString();
        });
    }
    
    // Handle sort dropdown change
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const selectedSort = this.value;
            console.log('Sort changed to:', selectedSort); // Debug log
            const currentUrl = new URL(window.location);
            currentUrl.searchParams.set('sort', selectedSort);
            currentUrl.searchParams.set('page', '1'); // Reset to first page when sorting
            console.log('Redirecting to:', currentUrl.toString()); // Debug log
            window.location.href = currentUrl.toString();
        });
        
        // Ensure the dropdown shows the current sort value
        const urlParams = new URLSearchParams(window.location.search);
        const currentSort = urlParams.get('sort') || 'dateCreated_desc';
        
        // Force update the dropdown value
        sortSelect.value = currentSort;
        console.log('Setting dropdown value to:', currentSort); // Debug log
        
        // Double-check after a small delay to ensure it's set
        setTimeout(() => {
            if (sortSelect.value !== currentSort) {
                sortSelect.value = currentSort;
                console.log('Corrected dropdown value to:', currentSort);
            }
        }, 100);
    }

    document.querySelectorAll('.callslip-btn').forEach(button => {
        button.addEventListener('click', () => {
            const student = button.getAttribute('data-student');
            const date = button.getAttribute('data-date');
            const timeslot = button.getAttribute('data-timeslot');
            const counselor = button.getAttribute('data-counselor');
Swal.fire({
    imageUrl: 'theracarelogo.png',  // Change to your logo path
    imageWidth: 180,
    imageHeight: 180,
    imageAlt: 'School Logo',
    customClass: {
        image: 'swal2-image-custom'
    },
    html: `
        <style>
            .swal2-image-custom {
                margin-bottom: 10px !important;
            }
        </style>
        <h2 style="margin: 0; margin-top: 5px; font-weight: bold; font-size: 1.5rem;">GUIDANCE OFFICE</h2>
        <h4 style="margin-top: 0; font-weight: normal; font-size: 1.2rem;">CALL SLIP</h4>
        <hr style="margin: 10px 0;">
        <p>Good day, Ma'am/Sir,<br><br>
        Please allow <strong>${student}</strong> to report to the guidance office on 
        <strong>${date}</strong> at <strong>${timeslot}</strong> for consultation.<br><br>
        Thank you,<br>
        <strong>${counselor}</strong></p>
        <hr style="margin: 15px 0;">
        <p style="font-size: 0.9em; color: #666; font-style: italic;">
        <strong>Note:</strong> Another call slip shall be generated and it shall contain the commencement of the consultation. 
        If the student did not show the second call slip, it means he/she never attended the scheduled consultation. 
        Thank you for your cooperation.
        </p>
        <div style="margin-top: 20px;">
            <button id="downloadCallSlip" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700" style="border: none; cursor: pointer;">
                📄 Download as PDF
            </button>
        </div>
    `,
    confirmButtonText: 'Close',
    confirmButtonColor: '#007BFF',
    title: '',
    icon: null, // no icon because we use imageUrl
    showCancelButton: false,
    allowOutsideClick: false,
    didOpen: () => {
        // Add event listener for download button
        document.getElementById('downloadCallSlip').addEventListener('click', () => {
            generateCallSlipPDF(student, date, timeslot, counselor);
        });
    }
});

    });
});

    const THERACARE_LOGO_SRC = 'theracarelogo.png';
    let cachedTheraLogo = null;
    function loadTheraLogo() {
        return new Promise((resolve, reject) => {
            if (cachedTheraLogo) {
                resolve(cachedTheraLogo);
                return;
            }
            const img = new Image();
            img.onload = () => {
                cachedTheraLogo = img;
                resolve(img);
            };
            img.onerror = reject;
            img.src = THERACARE_LOGO_SRC;
        });
    }

    // Function to generate and download Call Slip PDF
    async function generateCallSlipPDF(student, date, timeslot, counselor) {
        // Create new PDF document
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        let currentY = 30;
        
        try {
            const logo = await loadTheraLogo();
            doc.addImage(logo, 'PNG', 88, 10, 35, 35);
            currentY = 55;
        } catch (error) {
            console.warn('Unable to load TheraCare logo for call slip.', error);
        }
        
        // Set font
        doc.setFont("helvetica");
        
        // Add logo (if you have a logo image)
        // You can add a logo here if needed
        // doc.addImage('logo.jpg', 'JPEG', 15, 10, 30, 30);
        
        // Add header
        doc.setFontSize(20);
        doc.setFont("helvetica", "bold");
        doc.text("GUIDANCE OFFICE", 105, currentY, { align: "center" });
        
        currentY += 10;
        doc.setFontSize(16);
        doc.setFont("helvetica", "normal");
        doc.text("CALL SLIP", 105, currentY, { align: "center" });
        
        // Add line
        doc.setLineWidth(0.5);
        currentY += 5;
        doc.line(20, currentY, 190, currentY);
        currentY += 15;
        
        // Add content
        doc.setFontSize(12);
        doc.text("Good day, Ma'am/Sir,", 20, currentY);
        
        currentY += 15;
        doc.text("Please allow " + student + " to report to the guidance office on", 20, currentY);
        currentY += 10;
        doc.text(date + " at " + timeslot + " for consultation.", 20, currentY);
        
        currentY += 20;
        doc.text("Thank you,", 20, currentY);
        currentY += 10;
        doc.text(counselor, 20, currentY);
        
        // Add note about second call slip
        doc.setFontSize(10);
        doc.setFont("helvetica", "italic");
        currentY += 15;
        doc.text("Note: Another call slip shall be generated and it shall contain the commencement of the consultation.", 20, currentY, { maxWidth: 170 });
        currentY += 10;
        doc.text("If the student did not show the second call slip, it means he/she never attended the scheduled consultation.", 20, currentY, { maxWidth: 170 });
        currentY += 10;
        doc.text("Thank you for your cooperation.", 20, currentY, { maxWidth: 170 });
        
        // Add date generated
        doc.setFontSize(10);
        doc.setFont("helvetica", "italic");
        doc.text("Generated on: " + new Date().toLocaleDateString(), 20, 200);
        
        // Save the PDF
        const fileName = `CallSlip_${student.replace(/\s+/g, '_')}_${date}.pdf`;
        doc.save(fileName);
        
        // Show success message
        Swal.fire({
            title: 'PDF Downloaded!',
            text: 'Call slip has been downloaded successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }

    // Function to generate and download Excuse Slip PDF
    async function generateExcuseSlipPDF(student, date, timeslot, counselor, notes = '') {
        // Create new PDF document
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        let currentY = 30;
        
        try {
            const logo = await loadTheraLogo();
            doc.addImage(logo, 'PNG', 88, 10, 35, 35);
            currentY = 55;
        } catch (error) {
            console.warn('Unable to load TheraCare logo for excuse slip.', error);
        }
        
        // Set font
        doc.setFont("helvetica");
        
        // Add header
        doc.setFontSize(20);
        doc.setFont("helvetica", "bold");
        doc.text("GUIDANCE OFFICE", 105, currentY, { align: "center" });
        
        currentY += 10;
        doc.setFontSize(16);
        doc.setFont("helvetica", "normal");
        doc.text("EXCUSE SLIP", 105, currentY, { align: "center" });
        
        // Add line
        doc.setLineWidth(0.5);
        currentY += 5;
        doc.line(20, currentY, 190, currentY);
        currentY += 15;
        
        // Add content
        doc.setFontSize(12);
        doc.text("Good day, Ma'am/Sir,", 20, currentY);
        
        currentY += 15;
        doc.text("This is to certify that " + student + " has completed a guidance consultation on", 20, currentY);
        currentY += 10;
        doc.text(date + " at " + timeslot + ".", 20, currentY);
        currentY += 15;
        doc.text("Please allow this as an official excuse for any missed classes or activities during the stated time.", 20, currentY, { maxWidth: 170 });
        
        currentY += 15;
        doc.text("Thank you,", 20, currentY);
        currentY += 10;
        doc.text(counselor, 20, currentY);
        
        // Add date generated
        doc.setFontSize(10);
        doc.setFont("helvetica", "italic");
        doc.text("Generated on: " + new Date().toLocaleDateString(), 20, 180);
        
        // Save the PDF
        const fileName = `ExcuseSlip_${student.replace(/\s+/g, '_')}_${date}.pdf`;
        doc.save(fileName);
        
        // Show success message
        Swal.fire({
            title: 'PDF Downloaded!',
            text: 'Excuse slip has been downloaded successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }

    // Handle Excuse Slip button clicks
    document.querySelectorAll('.excuseslip-btn').forEach(button => {
        button.addEventListener('click', () => {
            const student = button.getAttribute('data-student');
            const date = button.getAttribute('data-date');
            const timeslot = button.getAttribute('data-timeslot');
            const counselor = button.getAttribute('data-counselor');
            const notes = button.getAttribute('data-notes');
            
            Swal.fire({
                imageUrl: 'theracarelogo.png',
                imageWidth: 180,
                imageHeight: 180,
                imageAlt: 'School Logo',
                customClass: {
                    image: 'swal2-image-custom'
                },
                html: `
                    <style>
                        .swal2-image-custom {
                            margin-bottom: 10px !important;
                        }
                    </style>
                    <h2 style="margin: 0; margin-top: 5px; font-weight: bold; font-size: 1.5rem;">GUIDANCE OFFICE</h2>
                    <h4 style="margin-top: 0; font-weight: normal; font-size: 1.2rem;">EXCUSE SLIP</h4>
                    <hr style="margin: 10px 0;">
                    <p>Good day, Ma'am/Sir,<br><br>
                    This is to certify that <strong>${student}</strong> has completed a guidance consultation on 
                    <strong>${date}</strong> at <strong>${timeslot}</strong>.<br><br>
                    Please allow this as an official excuse for any missed classes or activities during the stated time.<br><br>
                    Thank you,<br>
                    <strong>${counselor}</strong></p>
                    <div style="margin-top: 20px;">
                        <button id="downloadExcuseSlip" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700" style="border: none; cursor: pointer;">
                            📄 Download as PDF
                        </button>
                    </div>
                `,
                confirmButtonText: 'Close',
                confirmButtonColor: '#007BFF',
                title: '',
                icon: null,
                showCancelButton: false,
                allowOutsideClick: false,
                didOpen: () => {
                    document.getElementById('downloadExcuseSlip').addEventListener('click', () => {
                        generateExcuseSlipPDF(student, date, timeslot, counselor, notes);
                    });
                }
            });
        });
    });

    // Handle View Diagnosis button clicks
    document.querySelectorAll('.view-diagnosis-btn').forEach(button => {
        button.addEventListener('click', () => {
            const notes = button.getAttribute('data-notes');
            const counselor = button.getAttribute('data-counselor');
            const followup = button.getAttribute('data-followup') === '1';
            const followupHtml = followup
              ? `<div class="mt-4 flex items-center text-sm text-blue-700">
                    <i class="fas fa-calendar-check mr-2"></i>
                    Recommended for another consultation.
                 </div>`
              : '';
            
            Swal.fire({
                title: 'Diagnosis Notes',
                html: `
                    <div class="text-left p-4 bg-gray-50 rounded-lg border border-gray-200 mt-2">
                        <p class="font-semibold">From: ${counselor}</p>
                        <div class="mt-4 p-3 bg-white rounded border border-gray-300">
                            ${notes.replace(/\n/g, '<br>')}
                        </div>
                        ${followupHtml}
                    </div>
                `,
                confirmButtonText: 'Close',
                confirmButtonColor: '#007BFF',
                width: '600px'
            });
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    // Handle Remove button (for Rejected bookings)
    document.querySelectorAll('.remove-btn').forEach(button => {
        button.addEventListener('click', function () {
            const bookingId = this.getAttribute('data-id');

            Swal.fire({
                title: 'Are you sure you want to remove this booking?',
                text: "You won't be able to undo this action!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('remove_appointment.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ id: bookingId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire(
                                'Removed!',
                                'Your booking has been removed.',
                                'success'
                            ).then(() => {
                                location.reload(); // Reload the page to reflect changes
                            });
                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    });
                }
            });
        });
    });

    // Handle Cancel button (for Pending bookings)
    document.querySelectorAll('.cancel-btn').forEach(button => {
        button.addEventListener('click', function () {
            const bookingId = this.getAttribute('data-id');

            Swal.fire({
                title: 'Are you sure you want to cancel this booking?',
                text: "You won't be able to undo this action!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, cancel it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('cancel_booking.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ id: bookingId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire(
                                'Cancelled!',
                                'Your booking has been cancelled.',
                                'success'
                            ).then(() => {
                                location.reload(); // Reload the page to reflect changes
                            });
                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    });
                }
            });
        });
    });
});
    

    const timeSlotSelect = document.getElementById("timeSlotSelect");

    const timeSlots = [
        "08:00 AM - 09:00 AM",
        "09:00 AM - 10:00 AM",
        "10:00 AM - 11:00 AM",
        "11:00 AM - 12:00 PM",
        "01:00 PM - 02:00 PM",
        "02:00 PM - 03:00 PM",
        "03:00 PM - 04:00 PM",
        "04:00 PM - 05:00 PM"
    ];

    function populateTimeSlots(bookedSlots = []) {
        timeSlotSelect.innerHTML = ''; // Clear existing options

        timeSlots.forEach(slot => {
            const option = document.createElement("option");
            option.value = slot;
            option.textContent = slot;

            // If the time slot is already booked, disable it
            if (bookedSlots.includes(slot)) {
                option.disabled = true;
                option.style.color = 'gray';
            }

            timeSlotSelect.appendChild(option);
        });
    }

    // Initial population of time slots
    populateTimeSlots();

    const calendarContainer = document.getElementById("calendarContainer");
    const datepickerInput = document.getElementById("datepickerInput");

    let currentDate = new Date();
    let selectedDate = null;

    // Event listener to show the calendar when the input is clicked
    datepickerInput.addEventListener("click", (event) => {
        event.stopPropagation(); // Prevent the click event from propagating to the document
        calendarContainer.classList.toggle("hidden");
        generateCalendar(currentDate.getMonth(), currentDate.getFullYear());
    });

    // Close the calendar if the user clicks outside of it
    document.addEventListener("click", (event) => {
        if (!calendarContainer.contains(event.target) && event.target !== datepickerInput) {
            calendarContainer.classList.add("hidden");
        }
    });

    // Prevent clicks on the calendar container from closing it
    calendarContainer.addEventListener("click", (event) => {
        event.stopPropagation();
    });

    function generateCalendar(month, year) {
    calendarContainer.innerHTML = ''; // Clear previous calendar

    const daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    const calendar = document.createElement("div");
    calendar.className = "p-4";

    const nav = document.createElement("div");
    nav.className = "flex justify-between items-center mb-2";
    nav.innerHTML = `
        <button id="prevMonth" class="text-blue-600 hover:text-blue-800 text-xl">
            <i class="fas fa-chevron-left"></i>
        </button>
        <h2 class="text-lg font-bold text-center flex-1">${new Date(year, month).toLocaleString('default', { month: 'long' })} ${year}</h2>
        <button id="nextMonth" class="text-blue-600 hover:text-blue-800 text-xl">
            <i class="fas fa-chevron-right"></i>
        </button>
    `;
    calendar.appendChild(nav);

    const daysRow = document.createElement("div");
    daysRow.className = "grid grid-cols-7 text-sm font-bold text-center mb-2";
    daysRow.innerHTML = daysOfWeek.map(day => `<div>${day}</div>`).join('');
    calendar.appendChild(daysRow);

    const days = document.createElement("div");
    days.className = "grid grid-cols-7 text-center gap-y-1";

    const firstDay = new Date(year, month).getDay();
    const totalDays = new Date(year, month + 1, 0).getDate();

    for (let i = 0; i < firstDay; i++) {
        days.appendChild(document.createElement("div"));
    }

    for (let i = 1; i <= totalDays; i++) {
        const dayCell = document.createElement("div");
        dayCell.className = "cursor-pointer hover:bg-blue-100 p-2";

        const currentDay = new Date(year, month, i);
        const today = new Date();
        today.setHours(0, 0, 0, 0); // Reset time to start of day for accurate comparison
        const dayOfWeek = currentDay.getDay();
        const isPastDate = currentDay < today;
        const isWeekend = dayOfWeek === 0 || dayOfWeek === 6;

        if (isPastDate || isWeekend) {
            dayCell.classList.add("text-gray-400", "cursor-not-allowed");
            if (isPastDate) {
                dayCell.title = "Past date - Not Available";
            } else {
                dayCell.title = "Weekend - Not Available";
            }
        } else {
            dayCell.addEventListener("click", () => {
                selectedDate = new Date(year, month, i);
                selectedDate.setMinutes(selectedDate.getMinutes() - selectedDate.getTimezoneOffset());
                datepickerInput.value = selectedDate.toLocaleDateString();
                calendarContainer.classList.add("hidden");

                // Fetch available time slots for the selected date
                const selectedDateFormatted = selectedDate.toISOString().split('T')[0];
                fetch('check_availability.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ date_of_booking: selectedDateFormatted })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        populateTimeSlots(data.booked_slots);
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: data.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error fetching availability:', error);
                });
            });
        }

        dayCell.innerText = i;
        days.appendChild(dayCell);
    }

    calendar.appendChild(days);
    calendarContainer.appendChild(calendar);

    document.getElementById("prevMonth").addEventListener("click", () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        generateCalendar(currentDate.getMonth(), currentDate.getFullYear());
    });

    document.getElementById("nextMonth").addEventListener("click", () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        generateCalendar(currentDate.getMonth(), currentDate.getFullYear());
    });
}

    // Handle reason selection change
    document.getElementById("reasonSelect").addEventListener("change", function() {
        if (this.value === "Others") {
            Swal.fire({
                title: 'Please specify your reason',
                input: 'text',
                inputPlaceholder: 'Enter your reason for appointment...',
                showCancelButton: true,
                confirmButtonText: 'Submit',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'You need to write something!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Store the custom reason in a data attribute
                    this.setAttribute('data-custom-reason', result.value);
                } else {
                    // Reset the selection if cancelled
                    this.value = "";
                }
            });
        }
    });

    // Handle booking the appointment
    document.getElementById("bookNowBtn").addEventListener("click", function() {
    const timeSlot = timeSlotSelect.value;
    const reasonSelect = document.getElementById("reasonSelect");
    let reason = reasonSelect.value;

    // If "Others" was selected, use the custom reason
    if (reason === "Others") {
        reason = reasonSelect.getAttribute('data-custom-reason');
        if (!reason) {
            Swal.fire('Please specify your reason first!', '', 'warning');
            return;
        }
    }

    if (selectedDate && timeSlot && reason) {
        const formattedDate = selectedDate.toISOString().split('T')[0];
        
        // Check if selected date is not in the past
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        if (selectedDate < today) {
            Swal.fire('Invalid Date!', 'You cannot book an appointment for a past date.', 'warning');
            return;
        }

        const bookingData = {
            date_of_booking: formattedDate,
            time_slot: timeSlot,
            reason: reason
        };

        fetch('check_availability.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(bookingData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
               fetch('save_appointment.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(bookingData)
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        Swal.fire({
            title: 'Booking Success!',
            text: 'Your appointment has been booked.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            // Reload the page after booking is successful
            location.reload();
        });

                        const newBookingRow = document.createElement("tr");
                        const booking = data.newBooking;
                        const isPending = booking.status.toLowerCase() === 'pending';

                        newBookingRow.innerHTML = 
    `<td class='px-4 py-2'>${booking.dateCreated}</td>
     <td class='px-4 py-2'>${booking.status}</td>
     <td class='px-4 py-2'>${booking.datepicked}</td>
     <td class='px-4 py-2'>${booking.timeslot}</td>
     <td class='px-4 py-2'>${booking.reason}</td>
     <td class='px-4 py-2'>${isPending ? "Refresh for updates" : "N/A"}</td>
     <td class='px-4 py-2'>
         ${isPending ? `<button class='cancel-btn bg-red-500 text-white px-2 py-1 rounded' data-id='${booking.id}'>Cancel</button>` : ""}
     </td>
     <td class='px-4 py-2'>
         <span class='text-gray-500'>${isPending ? "N/A" : "No diagnosis yet"}</span>
     </td>`;
                        // Prepend the new row
                        const tbody = document.getElementById("bookingTableBody");
                        tbody.prepend(newBookingRow);

                        // 🔁 Reattach event listener for new cancel button
                        const cancelBtn = newBookingRow.querySelector('.cancel-btn');
                        if (cancelBtn) {
                            cancelBtn.addEventListener('click', function () {
                                const bookingId = this.getAttribute('data-id');

                                Swal.fire({
                                    title: 'Are you sure you want to cancel this booking?',
                                    text: "You won't be able to undo this action!",
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Yes, cancel it!'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        fetch('cancel_booking.php', {
                                            method: 'POST',
                                            headers: { 'Content-Type': 'application/json' },
                                            body: JSON.stringify({ id: bookingId })
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                Swal.fire('Cancelled!', 'Your booking has been cancelled.', 'success')
                                                .then(() => location.reload());
                                            } else {
                                                Swal.fire('Error!', data.message, 'error');
                                            }
                                        });
                                    }
                                });
                            });
                        }
                     } else {
        Swal.fire('Booking Failed!', data.message, 'error');
    }
})
.catch(error => {
    console.error(error);
    Swal.fire('Error!', 'Something went wrong. Please try again later.', 'error');
});
            } else {
                Swal.fire('Booking Failed!', data.message, 'error');
            }
        })
        .catch(error => {
            console.error(error);
            Swal.fire('Error!', 'Something went wrong while checking availability.', 'error');
        });
    } else {
        Swal.fire('Please Select Date, Time Slot, and Reason!', '', 'warning');
    }
});




</script>


    <!--user profile floating icon on the top right corner--->
<?php include 'userfloatingicon.php'; ?>

<!--Chatbot--->
<?php include 'chat-bot.php'; ?>

<!-- Footer -->
<?php include 'footer.php'; ?>
</body>
</html>