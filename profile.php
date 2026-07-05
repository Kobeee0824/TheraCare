<?php
session_start();
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];

// DB connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT first_name, last_name, grade_level, profileimage FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($firstname, $lastname, $yearlevel, $profileimage);
$stmt->fetch();
$stmt->close();

// Appointment nudges now handled via email notifications

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>User Profile - TheraCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link href="styles.css" rel="stylesheet"/>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen m-0 p-0">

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
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="logout.php">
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
        <!-- Mobile Hamburger Button (Visible only on small screens) -->
        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 
                    backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>

        <!-- Main content -->
        <main class="flex flex-col w-full p-6">
            <h2 class="text-2xl font-bold mb-4">User Profile</h2>
            <section class="bg-white rounded-xl shadow-md overflow-hidden p-6 flex flex-col space-y-4">
                <div class="flex items-center space-x-6">
    <!-- Profile Initials instead of avatar -->
    <div class="w-32 h-32 flex items-center justify-center rounded-full border-4 border-blue-900 bg-blue-800 text-white text-4xl font-bold">
        <?php 
            $initials = strtoupper(substr($firstname, 0, 1) . substr($lastname, 0, 1));
            echo htmlspecialchars($initials);
        ?>
    </div>
    <div>
        <h3 class="text-xl font-semibold text-blue-900"><?php echo htmlspecialchars($firstname . ' ' . $lastname); ?></h3>
        <p class="text-sm text-blue-600">Student Number: <?php echo htmlspecialchars($username); ?></p>
        <p class="text-sm text-blue-600">Grade: <?php echo htmlspecialchars($yearlevel); ?></p>
    </div>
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
                    <input type="password" name="new_password" required pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$" title="At least 8 characters, with uppercase, lowercase, and a digit" class="w-full border border-gray-300 rounded-md p-2 pr-10 password-input" id="new_password">
                    <button type="button" class="absolute inset-y-0 right-0 px-3 text-gray-500 toggle-visibility" aria-label="Show password"><i class="fas fa-eye"></i></button>
                </div>
                <p class="text-xs text-gray-500 mt-1">Must be 8+ characters and include uppercase, lowercase, and a number.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-blue-700">Confirm New Password</label>
                <div class="relative">
                    <input type="password" name="confirm_password" required class="w-full border border-gray-300 rounded-md p-2 pr-10 password-input" id="confirm_password">
                    <button type="button" class="absolute inset-y-0 right-0 px-3 text-gray-500 toggle-visibility" aria-label="Show password"><i class="fas fa-eye"></i></button>
                </div>
                <p class="text-xs text-gray-500 mt-1" id="matchHint"></p>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closePasswordModal()" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400">Cancel</button>
                <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-800">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const menuBtn = document.getElementById('menu-btn');
const sidebar = document.getElementById('sidebar');
const closeSidebarBtn = document.getElementById('closeSidebarBtn');

// Function to close sidebar on mobile
const closeSidebar = () => {
    if (window.innerWidth < 1024) { // lg breakpoint
        sidebar.classList.add('-translate-x-full');
    }
};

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

// Close sidebar when clicking on navigation links (especially anchor links like #contact)
if (sidebar) {
    const navLinks = sidebar.querySelectorAll('nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Close sidebar on mobile after a short delay to allow smooth scroll
            setTimeout(closeSidebar, 100);
        });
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
const newPwd = document.getElementById('new_password');
const confirmPwd = document.getElementById('confirm_password');
const matchHint = document.getElementById('matchHint');
if (newPwd && confirmPwd && matchHint) {
    const updateHint = () => {
        if (confirmPwd.value.length === 0) { matchHint.textContent = ''; return; }
        matchHint.textContent = newPwd.value === confirmPwd.value ? 'Passwords match' : 'Passwords do not match';
        matchHint.className = 'text-xs mt-1 ' + (newPwd.value === confirmPwd.value ? 'text-green-600' : 'text-red-600');
    };
    newPwd.addEventListener('input', updateHint);
    confirmPwd.addEventListener('input', updateHint);
}

</script>

<?php include 'userfloatingicon.php'; ?>
<?php include 'chat-bot.php'; ?>
<?php include 'footer.php'; ?>
</body>
</html>
