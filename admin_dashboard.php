<?php
session_start();

// Include configuration
require_once 'config.php';

// Database connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_errno) {
    die("Failed to connect to database: " . $conn->connect_error);
}

// Check if the user is logged in AND is an admin
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || ($_SESSION['user_type'] ?? '') !== 'admin') {
    header('Location: landing.php');
    exit();
}

$username = $_SESSION['username'] ?? '';

// Fetch admin details
$stmt = $conn->prepare("SELECT first_name, last_name, profileimage FROM users WHERE username = ? AND user_type = 'admin'");
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->bind_result($firstname, $lastname, $profileimage);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>Admin Dashboard - TheraCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link href="styles.css" rel="stylesheet"/>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen m-0 p-0">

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
        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 
                    backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>

        <main class="flex flex-col w-full p-6">
            <h2 class="text-2xl font-bold mb-4">Admin Dashboard</h2>
            <section class="bg-white rounded-xl shadow-md overflow-hidden p-6 flex flex-col space-y-4">
    <div class="flex items-center space-x-6">
        <div class="w-32 h-32 flex items-center justify-center rounded-full bg-blue-800 text-white font-bold text-4xl border-4 border-blue-900">
            <?php echo htmlspecialchars(strtoupper(substr($firstname, 0, 1) . substr($lastname, 0, 1))); ?>
        </div>
        <div>
            <h3 class="text-xl font-semibold text-blue-900"><?php echo htmlspecialchars($firstname . ' ' . $lastname); ?></h3>
            <p class="text-sm text-blue-600">Username: <?php echo htmlspecialchars($username); ?></p>
            <p class="text-sm text-blue-600 font-bold">Role: Administrator</p>
        </div>
    </div>

    <div class="mt-4">
        <h4 class="text-lg font-semibold text-blue-900">Admin Quick Actions</h4>
        <ul class="list-disc ml-6">
            <li class="text-sm text-blue-600">Manage users in <a href="user_management.php" class="underline text-blue-800">User Management</a></li>
            <li class="text-sm text-blue-600">Post or review updates in the Community Blog</li>
            <li class="text-sm text-blue-600">Monitor platform activities</li>
        </ul>
    </div>

    <div class="mt-6">
        <button class="edit-profile-btn bg-blue-900 text-white text-sm font-semibold py-2 px-4 rounded-md hover:bg-blue-800 transition">Change Password</button>
    </div>
</section>

        </main>
    </div>
</div>

<!-- Change Password Modal -->
<div id="passwordModal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md space-y-4">
        <h3 class="text-xl font-bold text-blue-900">Change Password</h3>
        <form action="update_password.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-blue-700">Current Password</label>
                <div class="relative">
                    <input type="password" name="current_password" required class="w-full border border-gray-300 rounded-md p-2 pr-10 password-input">
                    <button type="button" class="absolute inset-y-0 right-0 px-3 text-gray-500 toggle-visibility" aria-label="Show password"><i class="fas fa-eye"></i></button>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-blue-700">New Password</label>
                <div class="relative">
                    <input type="password" name="new_password" required pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$" title="At least 8 characters, with uppercase, lowercase, and a digit" class="w-full border border-gray-300 rounded-md p-2 pr-10 password-input" id="new_password_admin">
                    <button type="button" class="absolute inset-y-0 right-0 px-3 text-gray-500 toggle-visibility" aria-label="Show password"><i class="fas fa-eye"></i></button>
                </div>
                <p class="text-xs text-gray-500 mt-1">Must be 8+ characters and include uppercase, lowercase, and a number.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-blue-700">Confirm New Password</label>
                <div class="relative">
                    <input type="password" name="confirm_password" required class="w-full border border-gray-300 rounded-md p-2 pr-10 password-input" id="confirm_password_admin">
                    <button type="button" class="absolute inset-y-0 right-0 px-3 text-gray-500 toggle-visibility" aria-label="Show password"><i class="fas fa-eye"></i></button>
                </div>
                <p class="text-xs text-gray-500 mt-1" id="matchHintAdmin"></p>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closePasswordModal()" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400">Cancel</button>
                <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-800">Update</button>
            </div>
        </form>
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

const passwordModal = document.getElementById('passwordModal');
document.querySelector('.edit-profile-btn').addEventListener('click', () => {
    passwordModal.classList.remove('hidden');
});
function closePasswordModal() {
    passwordModal.classList.add('hidden');
}

// Toggle password visibility
document.querySelectorAll('#passwordModal .toggle-visibility').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = btn.parentElement.querySelector('.password-input');
        const icon = btn.querySelector('i');
        if (!input || !icon) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.classList.toggle('fa-eye', !show);
        icon.classList.toggle('fa-eye-slash', show);
    });
});

// Live confirm match hint
const newPwdAdmin = document.getElementById('new_password_admin');
const confirmPwdAdmin = document.getElementById('confirm_password_admin');
const matchHintAdmin = document.getElementById('matchHintAdmin');
if (newPwdAdmin && confirmPwdAdmin && matchHintAdmin) {
    const updateHint = () => {
        if (confirmPwdAdmin.value.length === 0) { matchHintAdmin.textContent = ''; return; }
        matchHintAdmin.textContent = newPwdAdmin.value === confirmPwdAdmin.value ? 'Passwords match' : 'Passwords do not match';
        matchHintAdmin.className = 'text-xs mt-1 ' + (newPwdAdmin.value === confirmPwdAdmin.value ? 'text-green-600' : 'text-red-600');
    };
    newPwdAdmin.addEventListener('input', updateHint);
    confirmPwdAdmin.addEventListener('input', updateHint);
}
</script>

<?php include 'default_password_prompt.php'; ?>
<?php include 'userfloatingicon.php'; ?>
<?php include 'footer.php'; ?>
</body>
</html>
