<?php
// Start the session
session_start();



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
    <div class="flex-1 lg:ml-64 ml-0 w-full"> <!-- Added lg:ml-64 for large screens -->
        <!-- Mobile Hamburger Button (Visible only on small screens) -->
        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 
                    backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>

        <!-- Main content -->
        <main class="flex flex-col w-full p-0">
            <!-- Top image -->
            <div class="flex justify-center border-b border-gray-300">
                <img alt="A woman in a gray turtleneck and jeans sitting on a couch talking to a man in light blue scrubs sitting on another couch" class="w-full object-cover" src="theracareheader.png" style="height: 300px;">
            </div>

            <!-- Services section -->
            <section class="w-full px-4 py-6 mx-auto max-w-full">
                <h2 class="text-2xl font-bold mb-4">Our Services</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Card 1 -->
                    <article class="bg-white rounded-xl shadow-md overflow-hidden p-4 flex flex-col service-card">
                        <img alt="An open journal with handwritten notes and a cup of coffee" class="w-full h-48 object-cover rounded-md mb-4" height="200" src="Journal.png" width="300" />
                        <h3 class="font-bold text-blue-900 text-lg mb-2">Journal</h3>
                        <p class="text-blue-900 text-sm leading-tight mb-4">Privately express your thoughts and track your growth through daily journaling.</p>
                        <a href="journal.php">
                            <button class="mt-auto bg-blue-900 text-white text-sm font-semibold py-2 px-4 rounded-md hover:bg-blue-800 transition">Get Started</button>
                        </a>
                    </article>

                    <!-- Card 2 -->
                    <article class="bg-white rounded-xl shadow-md overflow-hidden p-4 flex flex-col service-card">
                        <img alt="A person holding a tablet with a mood tracker app and using a stylus" class="w-full h-48 object-cover rounded-md mb-4" height="200" src="mood-tracker.PNG" width="300" />
                        <h3 class="font-bold text-blue-900 text-lg mb-2">Mood Tracker</h3>
                        <p class="text-blue-900 text-sm leading-tight mb-4">Monitor and reflect on your emotional patterns over time.</p>
                        <a href="mood_tracker.php">
                            <button class="mt-auto bg-blue-900 text-white text-sm font-semibold py-2 px-4 rounded-md hover:bg-blue-800 transition">Get Started</button>
                        </a>
                    </article>

                    <!-- Card 3 -->
                    <article class="bg-white rounded-xl shadow-md overflow-hidden p-4 flex flex-col service-card">
                        <img alt="Two people holding hands in a supportive and comforting gesture" class="w-full h-48 object-cover rounded-md mb-4" height="200" src="https://storage.googleapis.com/a1aa/image/0bdf20ad-f4ea-4e1e-7fbf-ca92ed29b31a.jpg" width="300" />
                        <h3 class="font-bold text-blue-900 text-lg mb-2">Community Blog</h3>
                        <p class="text-blue-900 text-sm leading-tight mb-4">Share experiences, insights, and support within a safe and welcoming space.</p>
                        <a href="community_blog.php">
                            <button class="mt-auto bg-blue-900 text-white text-sm font-semibold py-2 px-4 rounded-md hover:bg-blue-800 transition">Get Started</button>
                        </a>
                    </article>

                    <!-- Card 4 -->
                 <article class="bg-white rounded-xl shadow-md overflow-hidden p-4 flex flex-col service-card">
    <img alt="A desk with a laptop, notebooks, and green plants near a window" class="w-full h-48 object-cover rounded-md mb-4" height="200" src="self-assessment.PNG" width="300" />
    <h3 class="font-bold text-blue-900 text-lg mb-2">Self-Assessment</h3>
    <p class="text-blue-900 text-sm leading-tight mb-4">Evaluate your mental well-being through guided questionaires and insights.</p>
    <a href="self_assessment.php"> <!-- Changed from maintenance.php -->
        <button class="mt-auto bg-blue-900 text-white text-sm font-semibold py-2 px-4 rounded-md hover:bg-blue-800 transition">Get Started</button>
    </a>                
</article>
                </div>
            </section>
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
<?php include 'default_password_prompt.php'; ?>
<?php include 'userfloatingicon.php'; ?>
<?php include 'chat-bot.php'; ?>
<?php include 'footer.php'; ?>



<!-- External Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="scripts.js" defer></script>


</body>
</html>
