<?php 
session_start();
require_once __DIR__ . '/config.php';

// Connect to DB
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_errno) {
    die("Failed to connect to database: " . $conn->connect_error);
}

// Restrict access to admin only
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || ($_SESSION['user_type'] ?? '') !== 'admin') {
    header('Location: landing.php');
    exit();
}

// Get admin details
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT first_name, last_name, profileimage FROM users WHERE username = ? AND user_type = 'admin'");
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->bind_result($firstname, $lastname, $profileimage);
$stmt->fetch();
$stmt->close();

// Handle filter and search
$roleFilter = $_GET['role'] ?? '';
$sectionFilter = $_GET['section'] ?? '';
$searchQuery = $_GET['search'] ?? '';

// Pagination parameters
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 20; // Users per page
$offset = ($page - 1) * $perPage;

$sql = "SELECT id, username, first_name, middle_name, last_name, email, grade_level, user_type, section, profileimage FROM users WHERE is_archived = 0";

if (!empty($roleFilter)) {
    $sql .= " AND user_type = '" . $conn->real_escape_string($roleFilter) . "'";
}

if (!empty($sectionFilter)) {
    $sql .= " AND section = '" . $conn->real_escape_string($sectionFilter) . "'";
}

if (!empty($searchQuery)) {
    $searchEscaped = $conn->real_escape_string($searchQuery);
    $sql .= " AND (username LIKE '%$searchEscaped%' OR first_name LIKE '%$searchEscaped%' OR middle_name LIKE '%$searchEscaped%' OR last_name LIKE '%$searchEscaped%' OR email LIKE '%$searchEscaped%')";
}

// Get total count for pagination
$countSql = str_replace("SELECT id, username, first_name, middle_name, last_name, email, grade_level, user_type, section, profileimage", "SELECT COUNT(*)", $sql);
$totalResult = $conn->query($countSql);
$totalUsers = $totalResult->fetch_row()[0];
$totalPages = ceil($totalUsers / $perPage);

$sql .= " ORDER BY id ASC LIMIT $perPage OFFSET $offset";
$result = $conn->query($sql);

// Fetch distinct roles and sections for dropdowns
$rolesResult = $conn->query("SELECT DISTINCT user_type FROM users ORDER BY user_type ASC");
$sectionsResult = $conn->query("SELECT DISTINCT section FROM users WHERE section IS NOT NULL AND section != '' ORDER BY section ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>User Management - TheraCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link href="styles.css" rel="stylesheet"/>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen m-0 p-0">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-blue-900 text-white lg:fixed lg:top-0 lg:left-0 lg:h-screen overflow-y-auto fixed inset-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 z-50">
        <div class="h-24 flex items-center justify-center border-b border-blue-800">
            <h1 class="text-4xl font-normal">
                <span class="text-cyan-400 font-bold underline-thera">Thera</span>Care
            </h1>
        </div>
        
        <nav class="flex flex-col mt-4 space-y-1">
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="admin_dashboard.php">
                <lord-icon src="https://cdn.lordicon.com/hrjifpbq.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Profile</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="community_blogadmin.php">
                <lord-icon src="https://cdn.lordicon.com/zpxybbhl.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Community Blog</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 bg-blue-800 text-cyan-200 transition" href="user_management.php">
                <lord-icon src="https://cdn.lordicon.com/wkvacbiw.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>User Management</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="archives.php">
                <lord-icon src="https://cdn.lordicon.com/rsbokaso.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Archives</span>
            </a>
             <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="password_reset_requests.php">
                <lord-icon src="https://cdn.lordicon.com/qhviklyi.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Password Reset Requests</span>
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

    <!-- Main content -->
    <div class="flex-1 lg:ml-64 ml-0 w-full">
        <!-- Mobile Hamburger -->
        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>

        <main class="flex flex-col w-full p-6">
            <h2 class="text-2xl font-bold mb-4">User Management</h2>
            
            <!-- Filter and Search Form -->
            <form method="GET" class="flex flex-wrap items-center gap-4 mb-6 bg-white p-4 shadow-md rounded-lg">
                <!-- Role Dropdown -->
                <div class="w-[250px]">
                    <select name="role" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm" onchange="this.form.submit()">
                        <option value="">All Roles</option>
                        <?php while ($roleRow = $rolesResult->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($roleRow['user_type']); ?>" <?php echo ($roleFilter === $roleRow['user_type']) ? 'selected' : ''; ?>>
                                <?php echo ucfirst(htmlspecialchars($roleRow['user_type'])); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Section Dropdown -->
                <div class="w-[250px]">
                    <select name="section" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm" onchange="this.form.submit()">
                        <option value="">All Sections</option>
                        <?php while ($sectionRow = $sectionsResult->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($sectionRow['section']); ?>" <?php echo ($sectionFilter === $sectionRow['section']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sectionRow['section']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Search Input -->
                <div class="w-[250px]">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Search users by name, username or email..." 
                               value="<?php echo htmlspecialchars($searchQuery); ?>" 
                               class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               oninput="setTimeout(() => { this.form.page.value = '1'; this.form.submit(); }, 500)">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <!-- Reset + Add User + Upload XLSX Buttons -->
                <div class="flex gap-2">
                    <!-- Hidden page input for search functionality -->
                    <input type="hidden" name="page" value="<?php echo $page; ?>">
                    
                    <a href="user_management.php" 
                       class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 transition text-sm flex items-center">
                        <i class="fas fa-sync-alt mr-2"></i> Reset
                    </a>

                    <button type="button" id="addUserBtn" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition text-sm flex items-center">
                        <i class="fas fa-user-plus mr-2"></i> Add User
                    </button>

                    <button type="button" id="uploadXlsxBtn" 
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-md transition text-sm flex items-center">
                        <i class="fas fa-file-excel mr-2"></i> Batch Upload 
                    </button>
                    <input type="file" id="xlsxFileInput" accept=".xlsx" style="display:none" />
                </div>
            </form>

            <!-- User Table -->
            <div class="overflow-x-auto bg-white shadow-md rounded-lg">
                <table class="min-w-full border border-gray-200">
                    <thead class="bg-blue-900 text-white">
                        <tr>
                            <th class="py-2 px-4 border">#</th>
                            <th class="py-2 px-4 border">Username / School ID</th>
                            <th class="py-2 px-4 border">Last Name</th>
                            <th class="py-2 px-4 border">First Name</th>
                            <th class="py-2 px-4 border">Middle Name</th>
                            <th class="py-2 px-4 border">Email</th>
                            <th class="py-2 px-4 border">Grade Level</th>
                            <th class="py-2 px-4 border">Section</th>
                            <th class="py-2 px-4 border">Role</th>
                            <th class="py-2 px-4 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php 
                            $counter = $offset + 1; // Start counter from correct number based on page
                            while($row = $result->fetch_assoc()): 
                                ?>
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border text-center"><?php echo $counter++; ?></td>
                                    <td class="py-2 px-4 border text-center"><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td class="py-2 px-4 border text-center"><?php echo htmlspecialchars($row['last_name']); ?></td>
                                    <td class="py-2 px-4 border text-center"><?php echo htmlspecialchars($row['first_name']); ?></td>
                                    <td class="py-2 px-4 border text-center"><?php echo htmlspecialchars($row['middle_name']); ?></td>
                                    <td class="py-2 px-4 border text-center"><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td class="py-2 px-4 border text-center"><?php echo htmlspecialchars($row['grade_level']); ?></td>
                                    <td class="py-2 px-4 border text-center"><?php echo htmlspecialchars($row['section']); ?></td>
                                    <td class="py-2 px-4 border text-center"><?php echo ucfirst(htmlspecialchars($row['user_type'])); ?></td>
                                    <td class="py-2 px-4 border text-center">
    <button class="bg-yellow-400 hover:bg-yellow-500 text-white text-xs px-3 py-1 rounded mr-1 edit-btn" 
            data-id="<?php echo $row['id']; ?>">
        <i class="fas fa-edit"></i> Edit
    </button>
    <button class="bg-orange-500 hover:bg-orange-600 text-white text-xs px-3 py-1 rounded archive-btn" 
            data-id="<?php echo $row['id']; ?>">
        <i class="fas fa-archive"></i> Archive
    </button>
</td>

                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="py-4 px-4 text-center text-gray-500">No users found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Controls -->
            <?php if ($totalPages > 1): ?>
            <div class="flex items-center justify-between mt-6 bg-white px-4 py-3 border-t border-gray-200">
                <div class="flex items-center text-sm text-gray-700">
                    <span>Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $perPage, $totalUsers); ?> of <?php echo $totalUsers; ?> users</span>
                </div>
                
                <div class="flex items-center space-x-2">
                    <!-- Previous Button -->
                    <?php if ($page > 1): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" 
                           class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php else: ?>
                        <span class="px-3 py-2 text-sm font-medium text-gray-300 bg-gray-100 border border-gray-200 rounded-md cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i> Previous
                        </span>
                    <?php endif; ?>
                    
                    <!-- Page Numbers -->
                    <div class="flex space-x-1">
                        <?php
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);
                        
                        // Show first page if not in range
                        if ($startPage > 1): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => 1])); ?>" 
                               class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">1</a>
                            <?php if ($startPage > 2): ?>
                                <span class="px-3 py-2 text-sm font-medium text-gray-500">...</span>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-md"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                                   class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($endPage < $totalPages): ?>
                            <?php if ($endPage < $totalPages - 1): ?>
                                <span class="px-3 py-2 text-sm font-medium text-gray-500">...</span>
                            <?php endif; ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $totalPages])); ?>" 
                               class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"><?php echo $totalPages; ?></a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Next Button -->
                    <?php if ($page < $totalPages): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" 
                           class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php else: ?>
                        <span class="px-3 py-2 text-sm font-medium text-gray-300 bg-gray-100 border border-gray-200 rounded-md cursor-not-allowed">
                            Next <i class="fas fa-chevron-right"></i>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- Scripts -->
<script>
    const menuBtn = document.getElementById('menu-btn');
    const sidebar = document.getElementById('sidebar');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');

    if (menuBtn) {
        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
    }
    if (closeSidebarBtn) {
        closeSidebarBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
    }
</script>

<!-- SweetAlert2 Add User + Upload XLSX -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('addUserBtn').addEventListener('click', function () {
    Swal.fire({
        title: 'Add New User',
        html: `
            <select id="role" class="swal2-input">
                <option value="" disabled selected>Choose Role</option>
                <option value="student">Student</option>
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>
            <div id="role-error" class="text-red-500 text-xs mb-2 hidden"></div>

            <input id="username" class="swal2-input" placeholder="Username / School ID">
            <div id="username-error" class="text-red-500 text-xs mb-2 hidden"></div>

            <input id="lastname" class="swal2-input" placeholder="Last Name">
            <div id="lastname-error" class="text-red-500 text-xs mb-2 hidden"></div>

            <input id="firstname" class="swal2-input" placeholder="First Name">
            <div id="firstname-error" class="text-red-500 text-xs mb-2 hidden"></div>

            <input id="middlename" class="swal2-input" placeholder="Middle Name">
            <div id="middlename-error" class="text-red-500 text-xs mb-2 hidden"></div>

            <input id="email" type="email" class="swal2-input" placeholder="Email">
            <div id="email-error" class="text-red-500 text-xs mb-2 hidden"></div>

            <div id="grade-section-container">
                <input id="grade" class="swal2-input" placeholder="Grade Level">
                <div id="grade-error" class="text-red-500 text-xs mb-2 hidden"></div>

                <input id="section" class="swal2-input" placeholder="Section">
                <div id="section-error" class="text-red-500 text-xs mb-2 hidden"></div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Add User',
        cancelButtonText: 'Cancel',
        focusConfirm: false,
        didOpen: () => {
            // Add event listener for role selection
            document.getElementById('role').addEventListener('change', function() {
                const role = this.value;
                const gradeSectionContainer = document.getElementById('grade-section-container');
                
                if (role === 'staff' || role === 'admin') {
                    gradeSectionContainer.style.display = 'none';
                    // Clear the values when hidden
                    document.getElementById('grade').value = '';
                    document.getElementById('section').value = '';
                } else {
                    gradeSectionContainer.style.display = 'block';
                }
            });
        },
        preConfirm: () => {
            const fields = ['username','lastname','firstname','middlename','email','grade','section','role'];
            let isValid = true;

            // Reset errors
            fields.forEach(f => {
                const input = document.getElementById(f);
                const error = document.getElementById(f + '-error');
                input.classList.remove('border-red-500');
                error.classList.add('hidden');
                error.textContent = '';
            });

            const username = document.getElementById('username').value.trim();
            const lastname = document.getElementById('lastname').value.trim();
            const firstname = document.getElementById('firstname').value.trim();
            const middlename = document.getElementById('middlename').value.trim();
            const email = document.getElementById('email').value.trim();
            const grade = document.getElementById('grade').value.trim();
            const section = document.getElementById('section').value.trim();
            const role = document.getElementById('role').value;

            const usernamePattern = /^[A-Za-z0-9-]{5,}$/;
            const namePattern = /^[A-Za-z0-9ñÑ\s-]+$/;
            const gradePattern = /^[0-9]+$/;
            const sectionPattern = /^[A-Za-z0-9ñÑ\s.\-]+$/;
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!usernamePattern.test(username)) {
                document.getElementById('username').classList.add('border-red-500');
                const e = document.getElementById('username-error');
                e.textContent = 'At least 5 chars, letters/numbers/dash only';
                e.classList.remove('hidden');
                isValid = false;
            }
            if (!namePattern.test(lastname)) {
                document.getElementById('lastname').classList.add('border-red-500');
                const e = document.getElementById('lastname-error');
                e.textContent = 'Letters & numbers only';
                e.classList.remove('hidden');
                isValid = false;
            }
            if (!namePattern.test(firstname)) {
                document.getElementById('firstname').classList.add('border-red-500');
                const e = document.getElementById('firstname-error');
                e.textContent = 'Letters & numbers only';
                e.classList.remove('hidden');
                isValid = false;
            }
            if (middlename && !namePattern.test(middlename)) {
                document.getElementById('middlename').classList.add('border-red-500');
                const e = document.getElementById('middlename-error');
                e.textContent = 'Letters & numbers only';
                e.classList.remove('hidden');
                isValid = false;
            }
            if (!email) {
                document.getElementById('email').classList.add('border-red-500');
                const e = document.getElementById('email-error');
                e.textContent = 'Email cannot be empty';
                e.classList.remove('hidden');
                isValid = false;
            } else if (!emailPattern.test(email)) {
                document.getElementById('email').classList.add('border-red-500');
                const e = document.getElementById('email-error');
                e.textContent = 'Invalid email format (must contain @ and domain)';
                e.classList.remove('hidden');
                isValid = false;
            }
            // Only validate grade and section for student role
            if (role === 'student') {
                if (grade && !gradePattern.test(grade)) {
                    document.getElementById('grade').classList.add('border-red-500');
                    const e = document.getElementById('grade-error');
                    e.textContent = 'Numbers only';
                    e.classList.remove('hidden');
                    isValid = false;
                }
                if (section && !sectionPattern.test(section)) {
                    document.getElementById('section').classList.add('border-red-500');
                    const e = document.getElementById('section-error');
                    e.textContent = 'Use letters, numbers, spaces, dot or hyphen only';
                    e.classList.remove('hidden');
                    isValid = false;
                }
            }
            if (!role) {
                document.getElementById('role').classList.add('border-red-500');
                const e = document.getElementById('role-error');
                e.textContent = 'Role is required';
                e.classList.remove('hidden');
                isValid = false;
            }

            return isValid ? { 
                username, 
                lastname, 
                firstname, 
                middlename, 
                email, 
                grade: role === 'student' ? grade : '', 
                section: role === 'student' ? section : '', 
                role 
            } : false;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('add_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(result.value)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Check if password was generated
                    if (data.generated_password) {
                        Swal.fire({
                            title: 'User Added Successfully!',
                            html: `
                                <div class="text-left">
                                    <p class="mb-3">User has been added with a generated password:</p>
                                    <div class="bg-gray-100 p-3 rounded border">
                                        <p><strong>Username:</strong> ${data.username}</p>
                                        <p><strong>Name:</strong> ${data.name}</p>
                                        <p><strong>Type:</strong> ${data.user_type}</p>
                                        <p><strong>Password:</strong> <span class="font-mono bg-yellow-50 px-2 py-1 rounded">${data.generated_password}</span></p>
                                    </div>
                                    <p class="mt-3 text-sm text-gray-600">Please save this password securely and share it with the user.</p>
                                    <div class="mt-4">
                                        <button id="downloadSinglePassword" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded mr-2">Download as CSV</button>
                                        <button id="copySinglePassword" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Copy to Clipboard</button>
                                    </div>
                                </div>
                            `,
                            width: '600px',
                            confirmButtonText: 'OK',
                            allowOutsideClick: false,
                            didOpen: () => {
                                // Download CSV functionality
                                document.getElementById('downloadSinglePassword').addEventListener('click', () => {
                                    let csv = 'Username,Name,Email,Type,Password\n';
                                    csv += `${data.username},${data.name},${data.email},${data.user_type},${data.generated_password}\n`;
                                    
                                    const blob = new Blob([csv], { type: 'text/csv' });
                                    const url = window.URL.createObjectURL(blob);
                                    const a = document.createElement('a');
                                    a.href = url;
                                    a.download = `user_password_${data.username}_${new Date().toISOString().split('T')[0]}.csv`;
                                    a.click();
                                    window.URL.revokeObjectURL(url);
                                });
                                
                                // Copy to clipboard functionality
                                document.getElementById('copySinglePassword').addEventListener('click', () => {
                                    let text = `User Password Information:\n\n`;
                                    text += `Username: ${data.username}\n`;
                                    text += `Name: ${data.name}\n`;
                                    text += `Email: ${data.email}\n`;
                                    text += `Type: ${data.user_type}\n`;
                                    text += `Password: ${data.generated_password}\n`;
                                    
                                    navigator.clipboard.writeText(text).then(() => {
                                        Swal.fire('Copied!', 'User password copied to clipboard', 'success');
                                    }).catch(() => {
                                        Swal.fire('Error', 'Failed to copy to clipboard', 'error');
                                    });
                                });
                            }
                        }).then(() => location.reload());
                    } else {
                        Swal.fire('Success', data.message, 'success').then(() => location.reload());
                    }
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(() => Swal.fire('Error', 'Something went wrong!', 'error'));
        }
    });
});

// Upload XLSX
document.getElementById('uploadXlsxBtn').addEventListener('click', function () {
    document.getElementById('xlsxFileInput').click();
});

document.getElementById('xlsxFileInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('xlsx_file', file);

    fetch('upload_users.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Check if there are validation warnings
            if (data.has_warnings && data.skipped_rows && data.skipped_rows.length > 0) {
                // Show warnings with summary only
                let warningHtml = `<div class="text-left">
                    <h3 class="font-bold mb-3 text-orange-600">⚠️ Upload Warning</h3>
                    <p class="mb-3">${data.message}</p>`;
                
                // Add password table if passwords were generated
                if (data.generated_passwords && data.generated_passwords.length > 0) {
                    warningHtml += '<div class="mt-4"><h3 class="font-bold mb-3">Generated Passwords:</h3><table class="w-full border-collapse border border-gray-300"><thead><tr class="bg-gray-100"><th class="border border-gray-300 p-2">Username</th><th class="border border-gray-300 p-2">Name</th><th class="border border-gray-300 p-2">Email</th><th class="border border-gray-300 p-2">Type</th><th class="border border-gray-300 p-2">Password</th></tr></thead><tbody>';
                    
                    data.generated_passwords.forEach(user => {
                        warningHtml += `<tr><td class="border border-gray-300 p-2">${user.username}</td><td class="border border-gray-300 p-2">${user.name}</td><td class="border border-gray-300 p-2">${user.email}</td><td class="border border-gray-300 p-2">${user.user_type}</td><td class="border border-gray-300 p-2 font-mono bg-yellow-50">${user.password}</td></tr>`;
                    });
                    
                    warningHtml += '</tbody></table><p class="mt-3 text-sm text-gray-600">Please save these passwords securely and share them with the respective users.</p></div>';
                }
                
                warningHtml += '</div>';
                
                Swal.fire({
                    title: 'Upload Warning',
                    html: warningHtml,
                    width: '900px',
                    confirmButtonText: 'OK',
                    icon: 'warning',
                    allowOutsideClick: false
                }).then(() => location.reload());
            } else if (data.generated_passwords && data.generated_passwords.length > 0) {
                // Show password table for successful uploads with generated passwords
                let passwordTable = '<div class="text-left"><h3 class="font-bold mb-3">Generated Passwords:</h3><table class="w-full border-collapse border border-gray-300"><thead><tr class="bg-gray-100"><th class="border border-gray-300 p-2">Username</th><th class="border border-gray-300 p-2">Name</th><th class="border border-gray-300 p-2">Email</th><th class="border border-gray-300 p-2">Type</th><th class="border border-gray-300 p-2">Password</th></tr></thead><tbody>';
                
                data.generated_passwords.forEach(user => {
                    passwordTable += `<tr><td class="border border-gray-300 p-2">${user.username}</td><td class="border border-gray-300 p-2">${user.name}</td><td class="border border-gray-300 p-2">${user.email}</td><td class="border border-gray-300 p-2">${user.user_type}</td><td class="border border-gray-300 p-2 font-mono bg-yellow-50">${user.password}</td></tr>`;
                });
                
                passwordTable += '</tbody></table><p class="mt-3 text-sm text-gray-600">Please save these passwords securely and share them with the respective users.</p></div>';
                
                Swal.fire({
                    title: 'Batch Upload Successful!',
                    html: passwordTable + '<div class="mt-4"><button id="downloadPasswords" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded mr-2">Download as CSV</button><button id="copyPasswords" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Copy to Clipboard</button></div>',
                    width: '800px',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false,
                    didOpen: () => {
                        // Download CSV functionality
                        document.getElementById('downloadPasswords').addEventListener('click', () => {
                            let csv = 'Username,Name,Email,Type,Password\n';
                            data.generated_passwords.forEach(user => {
                                csv += `${user.username},${user.name},${user.email},${user.user_type},${user.password}\n`;
                            });
                            
                            const blob = new Blob([csv], { type: 'text/csv' });
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = `generated_passwords_${new Date().toISOString().split('T')[0]}.csv`;
                            a.click();
                            window.URL.revokeObjectURL(url);
                        });
                        
                        // Copy to clipboard functionality
                        document.getElementById('copyPasswords').addEventListener('click', () => {
                            let text = 'Generated Passwords:\n\n';
                            data.generated_passwords.forEach(user => {
                                text += `Username: ${user.username}\nName: ${user.name}\nEmail: ${user.email}\nType: ${user.user_type}\nPassword: ${user.password}\n\n`;
                            });
                            
                            navigator.clipboard.writeText(text).then(() => {
                                Swal.fire('Copied!', 'Passwords copied to clipboard', 'success');
                            }).catch(() => {
                                Swal.fire('Error', 'Failed to copy to clipboard', 'error');
                            });
                        });
                    }
                }).then(() => location.reload());
            } else {
                // Simple success message
                Swal.fire('Success', data.message, 'success').then(() => location.reload());
            }
        } else {
            // Show error message with summary only
            Swal.fire({
                title: 'Upload Failed',
                text: data.message,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(() => Swal.fire('Error', 'Something went wrong!', 'error'));
});

// edit btn
document.querySelectorAll('.edit-btn').forEach(button => {
    button.addEventListener('click', function () {
        const userId = this.getAttribute('data-id');
        console.log('Edit button clicked for user ID:', userId);

        fetch(`get_user.php?id=${userId}`)
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (!data.success) {
                    Swal.fire('Error', data.message, 'error');
                    return;
                }

                const u = data.user;

                Swal.fire({
                    title: 'Edit User',
                    html: `
                        <input id="username" class="swal2-input" placeholder="Username" value="${u.username}">
                        <div id="username-error" class="text-red-500 text-xs mb-2 hidden"></div>

                        <input id="lastname" class="swal2-input" placeholder="Last Name" value="${u.last_name}">
                        <div id="lastname-error" class="text-red-500 text-xs mb-2 hidden"></div>

                        <input id="firstname" class="swal2-input" placeholder="First Name" value="${u.first_name}">
                        <div id="firstname-error" class="text-red-500 text-xs mb-2 hidden"></div>

                        <input id="middlename" class="swal2-input" placeholder="Middle Name" value="${u.middle_name}">
                        <div id="middlename-error" class="text-red-500 text-xs mb-2 hidden"></div>

                        <input id="email" type="email" class="swal2-input" placeholder="Email" value="${u.email}">
                        <div id="email-error" class="text-red-500 text-xs mb-2 hidden"></div>

                        <div id="grade-section-container">
                            <input id="grade" class="swal2-input" placeholder="Grade Level" value="${u.grade_level}">
                            <div id="grade-error" class="text-red-500 text-xs mb-2 hidden"></div>

                            <input id="section" class="swal2-input" placeholder="Section" value="${u.section}">
                            <div id="section-error" class="text-red-500 text-xs mb-2 hidden"></div>
                        </div>

                        <select id="role" class="swal2-input">
                            <option value="student" ${u.user_type === 'student' ? 'selected' : ''}>Student</option>
                            <option value="staff" ${u.user_type === 'staff' ? 'selected' : ''}>Staff</option>
                            <option value="admin" ${u.user_type === 'admin' ? 'selected' : ''}>Admin</option>
                        </select>
                        <div id="role-error" class="text-red-500 text-xs mb-2 hidden"></div>
                    `,
                    confirmButtonText: 'Update',
                    focusConfirm: false,
                    didOpen: () => {
                        // Add event listener for role selection
                        document.getElementById('role').addEventListener('change', function() {
                            const role = this.value;
                            const gradeSectionContainer = document.getElementById('grade-section-container');
                            
                            if (role === 'staff' || role === 'admin') {
                                gradeSectionContainer.style.display = 'none';
                                // Clear the values when hidden
                                document.getElementById('grade').value = '';
                                document.getElementById('section').value = '';
                            } else {
                                gradeSectionContainer.style.display = 'block';
                            }
                        });
                        
                        // Set initial visibility based on current role
                        const currentRole = document.getElementById('role').value;
                        const gradeSectionContainer = document.getElementById('grade-section-container');
                        if (currentRole === 'staff' || currentRole === 'admin') {
                            gradeSectionContainer.style.display = 'none';
                        } else {
                            gradeSectionContainer.style.display = 'block';
                        }
                    },
                    preConfirm: () => {
                        const fields = ['username','lastname','firstname','middlename','email','grade','section','role'];
                        let isValid = true;

                        fields.forEach(f => {
                            const input = document.getElementById(f);
                            const error = document.getElementById(f + '-error');
                            input.classList.remove('border-red-500');
                            error.classList.add('hidden');
                            error.textContent = '';
                        });

                        const username = document.getElementById('username').value.trim();
                        const lastname = document.getElementById('lastname').value.trim();
                        const firstname = document.getElementById('firstname').value.trim();
                        const middlename = document.getElementById('middlename').value.trim();
                        const email = document.getElementById('email').value.trim();
                        const grade = document.getElementById('grade').value.trim();
                        const section = document.getElementById('section').value.trim();
                        const role = document.getElementById('role').value;

                        const usernamePattern = /^[A-Za-z0-9-]{5,}$/;
                        const namePattern = /^[A-Za-z0-9ñÑ\s-]+$/;
                        const gradePattern = /^[0-9]+$/;
                        const sectionPattern = /^[A-Za-z0-9ñÑ\s.\-]+$/;
                        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                        if (!usernamePattern.test(username)) {
                            document.getElementById('username').classList.add('border-red-500');
                            const e = document.getElementById('username-error');
                            e.textContent = 'At least 5 chars, letters/numbers/dash only';
                            e.classList.remove('hidden');
                            isValid = false;
                        }
                        if (!namePattern.test(lastname)) {
                            document.getElementById('lastname').classList.add('border-red-500');
                            const e = document.getElementById('lastname-error');
                            e.textContent = 'Letters & numbers only';
                            e.classList.remove('hidden');
                            isValid = false;
                        }
                        if (!namePattern.test(firstname)) {
                            document.getElementById('firstname').classList.add('border-red-500');
                            const e = document.getElementById('firstname-error');
                            e.textContent = 'Letters & numbers only';
                            e.classList.remove('hidden');
                            isValid = false;
                        }
                        if (middlename && !namePattern.test(middlename)) {
                            document.getElementById('middlename').classList.add('border-red-500');
                            const e = document.getElementById('middlename-error');
                            e.textContent = 'Letters & numbers only';
                            e.classList.remove('hidden');
                            isValid = false;
                        }
                        if (!email) {
                            document.getElementById('email').classList.add('border-red-500');
                            const e = document.getElementById('email-error');
                            e.textContent = 'Email cannot be empty';
                            e.classList.remove('hidden');
                            isValid = false;
                        } else if (!emailPattern.test(email)) {
                            document.getElementById('email').classList.add('border-red-500');
                            const e = document.getElementById('email-error');
                            e.textContent = 'Invalid email format (must contain @ and domain)';
                            e.classList.remove('hidden');
                            isValid = false;
                        }
                        // Only validate grade and section for student role
                        if (role === 'student') {
                            if (grade && !gradePattern.test(grade)) {
                                document.getElementById('grade').classList.add('border-red-500');
                                const e = document.getElementById('grade-error');
                                e.textContent = 'Numbers only';
                                e.classList.remove('hidden');
                                isValid = false;
                            }
                            if (section && !sectionPattern.test(section)) {
                                document.getElementById('section').classList.add('border-red-500');
                                const e = document.getElementById('section-error');
                                e.textContent = 'Use letters, numbers, spaces, dot or hyphen only';
                                e.classList.remove('hidden');
                                isValid = false;
                            }
                        }
                        if (!role) {
                            document.getElementById('role').classList.add('border-red-500');
                            const e = document.getElementById('role-error');
                            e.textContent = 'Role is required';
                            e.classList.remove('hidden');
                            isValid = false;
                        }
                        return isValid ? { 
                            id: u.id,
                            username,
                            last_name: lastname,
                            first_name: firstname,
                            middle_name: middlename,
                            email,
                            grade_level: role === 'student' ? grade : '',
                            section: role === 'student' ? section : '',
                            user_type: role
                        } : false;
                    }
                }).then(result => {
                    if (result.isConfirmed) {
                        fetch('update_user.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(result.value)
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Success', data.message, 'success').then(() => location.reload());
                            } else {
                                Swal.fire('Error', data.message, 'error');
                            }
                        })
                        .catch(() => Swal.fire('Error', 'Something went wrong!', 'error'));
                    }
                });
            });
    });
});

// Archive button functionality
document.querySelectorAll('.archive-btn').forEach(button => {
    button.addEventListener('click', function () {
        const userId = this.getAttribute('data-id');
        
        Swal.fire({
            title: 'Archive User?',
            text: "This user will be moved to archives and won't appear in the active user list.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f97316',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, archive it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('delete_user.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: userId })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Archived!', data.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'Something went wrong!', 'error'));
            }
        });
    });
});
</script>

<?php include 'userfloatingicon.php'; ?>
<?php include 'footer.php'; ?>
<?php $conn->close(); ?>

</body>
</html>
