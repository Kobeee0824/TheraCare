<?php
// Start the session
session_start();
require_once __DIR__ . '/config.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // If not logged in, redirect to the login page
    header('Location: landing.php');
    exit(); // Make sure no code runs after the redirect
}

// Ensure the session variable is set
if (!isset($_SESSION['username'])) {
    // If username is not set, you might want to handle the error here
    echo "Username not set in session.";
    exit();
}

$username = $_SESSION['username']; // Get the username from the session

// Database connection
$host = DB_HOST;
$db = DB_NAME;
$user = DB_USERNAME;
$pass = DB_PASSWORD;

// Create a PDO instance
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Fetch journal entries for the logged-in user
$stmt = $pdo->prepare("SELECT * FROM journal_entries WHERE username = :username ORDER BY created_at DESC");
$stmt->bindParam(':username', $username);
$stmt->execute();
$journal_entries = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If the form is submitted, insert the new journal entry into the database
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['title'], $_POST['body'])) {
    $title = $_POST['title'];
    $body = $_POST['body'];

    $stmt = $pdo->prepare("INSERT INTO journal_entries (username, title, body, created_at) VALUES (:username, :title, :body, NOW())");
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':body', $body);
    $stmt->execute();

    // After inserting, redirect to prevent re-submission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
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
    <!-- External CSS -->
    <link href="styles.css" rel="stylesheet"/>
</head>
<body class="bg-sky-100 text-blue-900 font-sans flex flex-col min-h-screen m-0 p-0">

<!-- Full page layout wrapper -->
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-blue-900 text-white fixed inset-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 lg:relative lg:w-64 z-50">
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
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="#">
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
    </aside>

    <!-- Main content wrapper -->
    <div class="flex-1 lg:ml-0 ml-0 w-full">

        <!-- Main content -->
        <main class="flex flex-col w-full p-0">
            <!-- Top image -->
            <div class="flex justify-center border-b border-gray-300">
                <img alt="Journal banner" class="w-full object-cover" src="Journal.png" style="height: 300px;">
            </div>

            <!-- Journal Section -->
            <div class="p-6 space-y-6">
                <div class="flex flex-col items-center space-y-4">
                    <h2 class="text-3xl font-bold text-blue-900">Journal</h2>
                    <button id="addJournalBtn" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-2 rounded-lg transition">
                        Add Journal
                    </button>
                </div>

                <!-- Journal Entries -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                    <?php if (empty($journal_entries)): ?>
                        <p class="text-center text-gray-600 col-span-full">No journal entries yet.</p>
                    <?php else: ?>
                        <?php foreach ($journal_entries as $entry): ?>
                            <div class="bg-white shadow-lg rounded-xl p-5 border border-blue-200">
                                <h3 class="text-xl font-semibold text-blue-800 mb-2"><?php echo htmlspecialchars($entry['title']); ?></h3>
                                <p class="text-gray-700 whitespace-pre-line"><?php echo nl2br(htmlspecialchars($entry['body'])); ?></p>
                                <p class="text-sm text-gray-400 mt-4 text-right">
                                    <?php echo date("F j, Y - g:i A", strtotime($entry['created_at'])); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Form for adding a new journal entry -->
                <form method="POST" class="mt-6">
                    <input type="text" name="title" placeholder="Title" required class="border p-2 w-full mb-4">
                    <textarea name="body" placeholder="Write your journal here..." required class="border p-2 w-full mb-4"></textarea>
                    <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-2 rounded-lg transition">
                        Submit Journal
                    </button>
                </form>
            </div>
        </main>
    </div>
</div>

<!-- External JavaScript -->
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
