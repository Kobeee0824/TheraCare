<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_type = $_SESSION['user_type'] ?? 'guest';
?>

<!-- Mobile Menu Button -->
<div id="mobileMenuButtonWrapper" class="md:hidden fixed top-4 left-4 z-50 transition-opacity duration-300">
    <button id="mobileMenuButton" class="p-3 bg-blue-600 text-white rounded-lg shadow-lg hover:bg-blue-700">
        <i class="fas fa-bars text-xl"></i>
    </button>
</div>

<!-- Sidebar -->
<div id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-blue-900 text-white z-40 transform -translate-x-full md:translate-x-0 transition-all duration-500 ease-in-out shadow-xl">
    <button id="sidebarCloseButton" class="md:hidden absolute top-4 right-4 text-white hover:text-blue-200">
        <i class="fas fa-times text-xl"></i>
    </button>
    <div class="p-4 border-b border-blue-800">
        <h1 class="text-2xl font-bold">TheraCare</h1>
        <p class="text-blue-200 text-sm"><?= htmlspecialchars(ucfirst($user_type)) ?> Home</p>
    </div>
    <nav class="mt-6 overflow-y-auto h-[calc(100%-80px)] px-4">
        <?php
        $menuItems = [
            'Home' => ['icon' => 'home', 'link' => 'home.php'],
            'Appointments' => ['icon' => 'calendar-alt', 'link' => 'appointment.php'],
            'Learning Materials' => ['icon' => 'graduation-cap', 'link' => 'learningmaterials.php'],
            'About Us' => ['icon' => 'circle-info', 'link' => '#contact'],
            'Contact' => ['icon' => 'book', 'link' => '#contact'],
            'Profile' => ['icon' => 'user', 'link' => 'profile.php'],
        ];

        foreach ($menuItems as $text => $item) {
            echo '<a href="'.$item['link'].'" class="block py-3 px-4 rounded mb-1 flex items-center hover:bg-blue-800 transition-all hover:pl-6">
                <i class="fas fa-'.$item['icon'].' mr-3"></i> '.$text.'
            </a>';
        }
        ?>
    </nav>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuButton = document.getElementById('mobileMenuButton');
    const menuButtonWrapper = document.getElementById('mobileMenuButtonWrapper');
    const sidebar = document.getElementById('sidebar');
    const closeButton = document.getElementById('sidebarCloseButton');

    const toggleSidebar = () => {
        sidebar.classList.toggle('-translate-x-full');
        menuButtonWrapper.classList.toggle('opacity-0');
        menuButtonWrapper.classList.toggle('pointer-events-none');
    };

    const closeSidebar = () => {
        // Only close on mobile (screen width < 768px)
        if (window.innerWidth < 768) {
            sidebar.classList.add('-translate-x-full');
            menuButtonWrapper.classList.remove('opacity-0', 'pointer-events-none');
        }
    };

    menuButton.addEventListener('click', toggleSidebar);
    closeButton.addEventListener('click', toggleSidebar);

    // Close sidebar when clicking on any navigation link (especially anchor links like #contact)
    const navLinks = sidebar.querySelectorAll('nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Close sidebar on mobile after a short delay to allow smooth scroll
            setTimeout(closeSidebar, 100);
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            sidebar.classList.remove('-translate-x-full');
            menuButtonWrapper.classList.add('opacity-0', 'pointer-events-none');
        } else {
            sidebar.classList.add('-translate-x-full');
            menuButtonWrapper.classList.remove('opacity-0', 'pointer-events-none');
        }
    });
});
</script>
