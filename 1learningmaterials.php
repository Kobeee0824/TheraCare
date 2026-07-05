<?php
session_start();

// Restrict to students
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'student') {
    header("Location: landing.php");
    exit();
}

// DB connection
$conn = new mysqli("localhost", "root", "", "db_theracare");
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// Fetch all learning materials
$result = $conn->query("SELECT * FROM learning_materials ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Learning Materials – TheraCare</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.lordicon.com/lordicon.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
      .fade-in {
          opacity: 0;
          transform: translateY(20px);
          animation: fadeInUp 0.8s ease forwards;
      }
      @keyframes fadeInUp {
          to {
              opacity: 1;
              transform: translateY(0);
          }
      }
  </style>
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
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="home.php">
                <lord-icon src="https://cdn.lordicon.com/wmwqvixz.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Home</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="appointment.php">
                <lord-icon src="https://cdn.lordicon.com/wmlleaaf.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Appointments</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 text-cyan-200 font-semibold transition" href="learningmaterials.php">
                <lord-icon src="https://cdn.lordicon.com/omiqopzf.json" trigger="morph" state="morph-book" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Learning Materials</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="1learningmaterials.php">
                <lord-icon src="https://cdn.lordicon.com/omiqopzf.json" trigger="morph" state="morph-book" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>1Learning Materials</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="#about">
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

    <!-- Main Content -->
    <div class="flex-1 lg:ml-64 w-full p-6">
        <!-- Hamburger (Mobile) -->
        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 
                    backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>

        <!-- Page Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-cyan-600">Learning Materials</h2>
        </div>

        <!-- Cards grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition p-4 flex flex-col h-full">
                    <?php if ($row['material_type'] === 'file'): ?>
                        <video controls class="w-full h-56 rounded-lg">
                            <source src="<?= $row['file_path'] ?>" type="video/mp4">
                        </video>
                    <?php elseif ($row['material_type'] === 'youtube'): ?>
                        <iframe class="w-full h-56 rounded-lg" src="<?= $row['file_path'] ?>" frameborder="0" allowfullscreen></iframe>
                    <?php elseif ($row['material_type'] === 'article'): ?>
                        <?php if (!empty($row['thumbnail'])): ?>
                            <img src="<?= $row['thumbnail'] ?>" class="w-full h-56 object-cover rounded-lg">
                        <?php endif; ?>
                    <?php endif; ?>
                    <h3 class="text-lg font-semibold mt-3 text-blue-800"><?= htmlspecialchars($row['title']) ?></h3>
                    <p class="text-gray-600 flex-grow"><?= htmlspecialchars($row['description']) ?></p>
                    <?php if ($row['material_type'] === 'article'): ?>
                        <a href="<?= $row['file_path'] ?>" target="_blank" class="mt-2 inline-block text-cyan-600 hover:underline">View Article</a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<!-- Sidebar toggle script -->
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

    menuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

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

</body>
</html>
