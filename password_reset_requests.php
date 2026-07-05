<?php
session_start();
require_once __DIR__ . '/config.php';

// Restrict to admin only
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: landing.php");
    exit();
}

$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// Optional status filter: 'All' (default), 'Pending', 'Completed'
$statusFilter = isset($_GET['status']) ? $_GET['status'] : 'All';
if (!in_array($statusFilter, ['All', 'Pending', 'Completed'], true)) {
    $statusFilter = 'All';
}

if ($statusFilter === 'All') {
    $result = $conn->query("SELECT * FROM password_reset_requests ORDER BY request_time DESC");
} else {
    $stmtList = $conn->prepare("SELECT * FROM password_reset_requests WHERE status = ? ORDER BY request_time DESC");
    $stmtList->bind_param("s", $statusFilter);
    $stmtList->execute();
    $result = $stmtList->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Reset Requests - TheraCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <script src="https://kit.fontawesome.com/a2d04a4a7d.js" crossorigin="anonymous"></script>
</head>
<body class="bg-sky-100 text-blue-900 flex">

    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-blue-900 text-white lg:fixed lg:top-0 lg:left-0 lg:h-screen overflow-y-auto 
        fixed inset-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 z-50">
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
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="archives.php">
                <lord-icon src="https://cdn.lordicon.com/rsbokaso.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Archives</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 bg-blue-800 text-cyan-200 transition" href="password_reset_requests.php">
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

    <!-- Main Content -->
    <main class="flex-1 lg:ml-64 p-6">
        <h1 class="text-2xl font-bold mb-6">Password Reset Requests</h1>

        <form method="get" class="mb-4 flex items-center space-x-3">
            <label for="status" class="text-sm text-blue-800">Filter by status:</label>
            <select id="status" name="status" class="border rounded px-3 py-2" onchange="this.form.submit()">
                <option value="All" <?= $statusFilter === 'All' ? 'selected' : '' ?>>All</option>
                <option value="Pending" <?= $statusFilter === 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Completed" <?= $statusFilter === 'Completed' ? 'selected' : '' ?>>Completed</option>
            </select>
        </form>

                <table class="w-full bg-white shadow-md rounded-lg">
    <thead class="bg-blue-900 text-white">
        <tr>
            <th class="py-2 px-4 border">#</th>
            <th class="py-2 px-4 border">Username</th>
            <th class="py-2 px-4 border">Email</th>
            <th class="py-2 px-4 border">Request Time</th>
            <th class="py-2 px-4 border">Status</th>
            <th class="py-2 px-4 border">Generated Password</th>
            <th class="py-2 px-4 border text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $count = 1; // start row counter
        while ($row = $result->fetch_assoc()): 
        ?>
        <tr class="hover:bg-gray-100">
            <td class="py-2 px-4 border text-center"><?= $count++; ?></td>
            <td class="py-2 px-4 border text-center"><?= htmlspecialchars($row['username']) ?></td>
            <td class="py-2 px-4 border text-center"><?= htmlspecialchars($row['email']) ?></td>
            <td class="py-2 px-4 border text-center"><?= $row['request_time'] ?></td>
            <td class="py-2 px-4 border text-center"><?= $row['status'] ?></td>
            <td class="py-2 px-4 border font-mono text-green-600 text-center">
                <?= $row['generated_password'] ? htmlspecialchars($row['generated_password']) : '---' ?>
            </td>
            <td class="py-2 px-4 border text-center">
                <?php $isCompleted = ($row['status'] === 'Completed'); ?>
                <button onclick="generatePassword(this, <?= $row['id'] ?>)" 
                        class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed px-4 py-2 rounded text-white"
                        <?= $isCompleted ? 'disabled' : '' ?>>
                    <?= $isCompleted ? 'Generated' : 'Generate Password' ?>
                </button>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>


    </main>

    <script>
    function generatePassword(btn, requestId) {
        if (btn.disabled) return;
        btn.disabled = true;
        const originalText = btn.textContent;
        btn.textContent = 'Generating...';
        Swal.fire({
            title: 'Generate new password?',
            text: "This will create and assign a new password to the user.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, generate it',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('generate_password.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + requestId
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        let message = 'Password: ' + data.password;
                        if (data.email_sent === true) {
                            message += '<br><br><span style="color: green;">✓ Email sent successfully to user</span>';
                        } else if (data.email_sent === false) {
                            message += '<br><br><span style="color: orange;">⚠ Email could not be sent: ' + (data.email_error || 'Unknown error') + '</span>';
                            message += '<br><small>You can manually share the password with the user.</small>';
                        }
                        Swal.fire({
                            title: 'Generated!',
                            html: message,
                            icon: 'success'
                        }).then(() => location.reload());
                    } else {
                        Swal.fire('Error', data.message, 'error');
                        btn.disabled = false;
                        btn.textContent = originalText;
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Network error. Please try again.', 'error');
                    btn.disabled = false;
                    btn.textContent = originalText;
                });
            } else {
                btn.disabled = false;
                btn.textContent = originalText;
            }
        });
    }
    </script>
</body>
</html>
