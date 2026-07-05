<?php
session_start();
require_once __DIR__ . '/config.php';
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: landing.php');
    exit();
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_errno) {
    die("Failed to connect to DB: " . $conn->connect_error);
}

$perPage = 40;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Count total archived users
$countRes = $conn->query("SELECT COUNT(*) AS total FROM users WHERE is_archived = 1");
$total = (int)($countRes->fetch_assoc()['total'] ?? 0);

// Fetch current page
$result = $conn->query("SELECT * FROM users WHERE is_archived = 1 ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Archives - TheraCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen m-0 p-0">

<div class="flex min-h-screen w-full">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-blue-900 text-white lg:fixed lg:top-0 lg:left-0 lg:h-screen overflow-y-auto fixed inset-y-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 z-50">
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
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="user_management.php">
                <lord-icon src="https://cdn.lordicon.com/wkvacbiw.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>User Management</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 bg-blue-800 text-cyan-200 transition" href="archives.php">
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
        <button id="closeSidebarBtn" class="lg:hidden absolute top-0 right-0 p-4 text-white focus:outline-none">
            <i class="fas fa-times"></i>
        </button>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 w-full lg:pl-64 p-6 transition-all duration-300">
        <!-- Mobile pull tab to open sidebar -->
        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>
        <h1 class="text-2xl font-bold mb-4">Archived Users</h1>

        <div class="bg-white shadow-md rounded-lg overflow-x-auto">
            <table class="min-w-full text-sm">
            <thead class="bg-blue-900 text-white">
                <tr>
                    <th class="py-2 px-4 border">#</th>
                    <th class="py-2 px-4 border">Username</th>
                    <th class="py-2 px-4 border">Full Name</th>
                    <th class="py-2 px-4 border">Email</th>
                    <th class="py-2 px-4 border">Role</th>
                    <th class="py-2 px-4 border">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $count = 1; // start row counter
                while ($row = $result->fetch_assoc()): 
                ?>
                    <tr class="hover:bg-gray-100">
                        <td class="py-2 px-4 border text-center"><?php echo $count++; ?></td>
                        <td class="py-2 px-4 border text-center"><?php echo htmlspecialchars($row['username']); ?></td>
                        <td class="py-2 px-4 border text-center">
                            <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']); ?>
                        </td>
                        <td class="py-2 px-4 border text-center"><?php echo htmlspecialchars($row['email']); ?></td>
                        <td class="py-2 px-4 border text-center"><?php echo ucfirst($row['user_type']); ?></td>
                        <td class="py-2 px-4 border text-center">
                            <button class="restore-btn bg-green-500 text-white px-3 py-1 rounded text-sm" data-id="<?php echo $row['id']; ?>">
                                Restore
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        </div>

        <?php 
          $totalPages = max(1, (int)ceil(($total ?? 0) / $perPage));
          if ($totalPages > 1): 
        ?>
        <div class="mt-6 flex flex-col items-center">
            <div class="text-sm text-gray-600 mb-3">Showing page <?php echo $page; ?> of <?php echo $totalPages; ?> (<?php echo $total; ?> archived users)</div>
            <nav class="flex items-center gap-2">
                <?php $baseQ = ''; ?>
                <a class="px-3 py-1 border rounded <?php echo $page<=1?'opacity-50 pointer-events-none':''; ?>" href="archives.php?page=<?php echo max(1,$page-1); ?><?php echo $baseQ; ?>">Prev</a>
                <?php for ($p = max(1,$page-2); $p <= min($totalPages, $page+2); $p++): ?>
                    <a class="px-3 py-1 border rounded <?php echo $p===$page?'bg-blue-600 text-white border-blue-600':''; ?>" href="archives.php?page=<?php echo $p; ?><?php echo $baseQ; ?>"><?php echo $p; ?></a>
                <?php endfor; ?>
                <a class="px-3 py-1 border rounded <?php echo $page>=$totalPages?'opacity-50 pointer-events-none':''; ?>" href="archives.php?page=<?php echo min($totalPages,$page+1); ?><?php echo $baseQ; ?>">Next</a>
            </nav>
        </div>
        <?php endif; ?>
    </main>
</div>

    <script>
    // Sidebar toggle for mobile
    (function() {
        const menuBtn = document.getElementById('menu-btn');
        const sidebar = document.getElementById('sidebar');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');
        if (menuBtn && sidebar) {
            menuBtn.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
            });
        }
        if (closeSidebarBtn && sidebar) {
            closeSidebarBtn.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
            });
        }
    })();

    document.querySelectorAll('.restore-btn').forEach(button => {
        button.addEventListener('click', function () {
            const userId = this.dataset.id;
            Swal.fire({
                title: 'Restore User?',
                text: 'Do you want to restore this user from the archive?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, restore',
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('restore_user.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: userId })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Restored!', data.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    });
                }
            });
        });
    });
    </script>
    
</body>
</html>
