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
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="landing.php">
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
        <main class="flex flex-col w-full p-0">
            <!-- Top image -->
            <div class="flex justify-center border-b border-gray-300">
                <img alt="A woman in a gray turtleneck and jeans sitting on a couch talking to a man in light blue scrubs sitting on another couch" class="w-full object-cover" src="theracareheader.png" style="height: 300px;">
            </div>

            <div class="flex flex-col min-h-screen">
    <div class="ml-0 md:ml-64 p-6 flex-grow">
        <div class="max-w-6xl pl-2 pr-4">
            <div class="flex justify-between items-start mb-8">
                <h1 class="text-3xl font-bold text-blue-900">Mood Tracker</h1>
                <div class="flex space-x-2 ml-4 mt-8">
                    <button onclick="window.location.href='mood_graphs.php'" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-chart-line mr-2"></i> Mood Analysis
                    </button>
                </div>
            </div>

            <!-- Mood Entry Section -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <!-- Mood Entry Form -->
                <div class="container mx-auto p-4">
                    <h2 class="text-2xl font-semibold text-blue-900 mb-2">How are you feeling today?</h2>

                    <form id="moodForm" method="post" novalidate>
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-4">
                            <?php
                            $moods = [
                                5 => [
                                    'name' => 'Happy', 
                                    'color' => 'bg-green-100', 
                                    'border' => 'border-green-400', 
                                    'icon' => 'fa-smile',
                                    'iconColor' => 'text-yellow-400',
                                    'description' => 'Happiness is a positive emotional state characterized by feelings of joy, contentment, and satisfaction.',
                                    'indications' => [
                                        'Feeling joyful or elated',
                                        'Smiling or laughing frequently',
                                        'Feeling content with your life',
                                        'Positive outlook on situations',
                                        'Increased energy and motivation'
                                    ]
                                ],
                                3 => [
                                    'name' => 'Sad', 
                                    'color' => 'bg-blue-100', 
                                    'border' => 'border-blue-400', 
                                    'icon' => 'fa-sad-tear',
                                    'iconColor' => 'text-blue-500',
                                    'description' => 'Sadness is an emotional pain associated with feelings of disadvantage, loss, or helplessness.',
                                    'indications' => [
                                        'Feeling down or low',
                                        'Tearfulness or crying',
                                        'Loss of interest in activities',
                                        'Feeling tired or low energy',
                                        'Withdrawing from others'
                                    ]
                                ],
                                2 => [
                                    'name' => 'Anxious', 
                                    'color' => 'bg-yellow-100', 
                                    'border' => 'border-yellow-400', 
                                    'icon' => 'fa-flushed',
                                    'iconColor' => 'text-orange-400',
                                    'description' => 'Anxiety is a feeling of unease, worry, or fear that can be mild or severe.',
                                    'indications' => [
                                        'Feeling nervous or restless',
                                        'Increased heart rate',
                                        'Rapid breathing or hyperventilation',
                                        'Trouble concentrating',
                                        'Feeling of impending danger'
                                    ]
                                ],
                                1 => [
                                    'name' => 'Angry', 
                                    'color' => 'bg-red-100', 
                                    'border' => 'border-red-400', 
                                    'icon' => 'fa-angry',
                                    'iconColor' => 'text-red-500',
                                    'description' => 'Anger is a strong feeling of annoyance, displeasure, or hostility.',
                                    'indications' => [
                                        'Feeling irritated or frustrated',
                                        'Increased heart rate',
                                        'Tensing muscles',
                                        'Clenching jaw or fists',
                                        'Feeling hot or flushed'
                                    ]
                                ],
                                4 => [
                                    'name' => 'Neutral', 
                                    'color' => 'bg-gray-100', 
                                    'border' => 'border-gray-400', 
                                    'icon' => 'fa-meh',
                                    'iconColor' => 'text-gray-500',
                                    'description' => 'A neutral mood is neither particularly positive nor negative, just balanced.',
                                    'indications' => [
                                        'Neither particularly happy nor sad',
                                        'Feeling calm and balanced',
                                        'No strong emotional reactions',
                                        'Going about your day routinely',
                                        'Feeling neither energized nor drained'
                                    ]
                                ]
                            ];
                            foreach ($moods as $id => $mood) {
                                echo '<div class="mood-option flex flex-col items-center p-4 rounded-lg cursor-pointer transition-all duration-200 ' . $mood['color'] . ' border-2 border-transparent hover:' . $mood['border'] . ' relative"
                                          data-mood-id="' . $id . '" data-mood-name="' . strtolower($mood['name']) . '">
                                        <i class="fas ' . $mood['icon'] . ' text-4xl mb-2 ' . $mood['iconColor'] . '"></i>
                                        <span class="font-medium">' . $mood['name'] . '</span>
                                        <input type="radio" name="mood_level" value="' . $id . '" style="position: absolute; opacity: 0;" required>
                                        <button type="button" onclick="event.stopPropagation(); showMoodDetails(' . htmlspecialchars(json_encode($mood), ENT_QUOTES) . ')" 
                                            class="absolute top-1 right-1 text-gray-500 hover:text-gray-700">
                                            <i class="fas fa-info-circle text-sm"></i>
                                        </button>
                                    </div>';
                            }
                            ?>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="block text-gray-700 mb-2">Additional Notes <span class="text-red-500">*</span></label>
                            <textarea id="notes" name="notes" rows="3" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-save mr-2"></i> Save Mood Entry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                    <i class="fas fa-check text-green-600 text-xl"></i>
                </div>
                <h3 id="successTitle" class="text-lg font-medium text-gray-900 mb-2">Successfully Submitted!</h3>
                <div class="mt-2">
                    <p id="successMessage" class="text-sm text-gray-500"></p>
                </div>
            </div>
            <div class="mt-5 text-center">
                <button type="button" onclick="document.getElementById('successModal').classList.add('hidden')" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Mood Details Modal -->
    <div id="moodDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
            <div class="flex justify-between items-start mb-4">
                <h3 id="moodDetailsTitle" class="text-xl font-semibold text-gray-900"></h3>
                <button type="button" onclick="document.getElementById('moodDetailsModal').classList.add('hidden')" 
                    class="text-gray-400 hover:text-gray-500">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mb-4">
                <p id="moodDetailsDescription" class="text-gray-700 mb-4"></p>
                <h4 class="font-medium text-gray-900 mb-2">Common Indications:</h4>
                <ul id="moodDetailsIndications" class="list-disc pl-5 space-y-1 text-gray-600"></ul>
            </div>
            <div class="mt-4 text-right">
                <button type="button" onclick="document.getElementById('moodDetailsModal').classList.add('hidden')" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Close
                </button>
            </div>
        </div>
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


    function showMoodDetails(mood) {
    const modal = document.getElementById('moodDetailsModal');
    const title = document.getElementById('moodDetailsTitle');
    const description = document.getElementById('moodDetailsDescription');
    const indicationsList = document.getElementById('moodDetailsIndications');
    
    // Set mood details
    title.textContent = mood.name;
    description.textContent = mood.description;
    
    // Clear previous indications
    indicationsList.innerHTML = '';
    
    // Add indications
    mood.indications.forEach(indication => {
        const li = document.createElement('li');
        li.textContent = indication;
        indicationsList.appendChild(li);
    });
    
    // Show modal
    modal.classList.remove('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    const moodForm = document.getElementById('moodForm');
    if (!moodForm) return;

    // Mood selection
    document.querySelectorAll('.mood-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.mood-option').forEach(opt => {
                opt.classList.remove('selected', 'border-2');
                opt.classList.remove(...Array.from(opt.classList).filter(c => 
                    c.startsWith('border-') && c.endsWith('-400')
                ));
            });
            
            const borderClass = this.className.match(/hover:(border-\w+-400)/)?.[1] || 'border-blue-400';
            this.classList.add('selected', 'border-2', borderClass);
            this.querySelector('input[type="radio"]').checked = true;
        });
    });

    // Form submission
    moodForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = moodForm.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.innerHTML;
        
        try {
            // Get form values
            const formData = new FormData(moodForm);
            const notes = formData.get('notes').trim();
            const moodLevel = formData.get('mood_level');
            const moodName = document.querySelector('.mood-option.selected')?.dataset.moodName || '';
            
            // Validate
            if (!moodLevel) {
                showAlert('Please select a mood', 'error');
                document.querySelectorAll('.mood-option').forEach(opt => {
                    opt.classList.add('border-2', 'border-red-400');
                });
                return;
            }
            
            if (!notes) {
                showAlert('Please enter notes', 'error');
                document.getElementById('notes').focus();
                document.getElementById('notes').classList.add('border-red-400');
                return;
            }

            // Update UI
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Saving...';

            // Convert FormData to URL-encoded format
            const urlEncodedData = new URLSearchParams(formData).toString();
            
            // Send request with proper content type
            const response = await fetch('save_mood.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json'
                },
                body: urlEncodedData
            });

            // Handle response
            const responseText = await response.text();
            let result;
            
            try {
                result = JSON.parse(responseText);
            } catch (e) {
                console.error('Invalid JSON response:', responseText);
                throw new Error('Server returned an invalid response');
            }

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Request failed');
            }

            // Success - show modal with encouraging message
            showSuccessModal(moodName);
            moodForm.reset();
            document.querySelectorAll('.mood-option').forEach(opt => {
                opt.classList.remove('selected', 'border-2');
                opt.classList.remove(...Array.from(opt.classList).filter(c => 
                    c.startsWith('border-') && c.endsWith('-400')
                ));
            });

        } catch (error) {
            console.error('Error:', error);
            showAlert(
                error.message.includes('Failed to fetch') ? 
                'Network error - please check your connection' : 
                error.message,
                'error'
            );
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        }
    });

    // Show success modal with mood-specific message
    function showSuccessModal(moodName) {
        const modal = document.getElementById('successModal');
        const title = document.getElementById('successTitle');
        const message = document.getElementById('successMessage');
        
        // Set mood-specific message
        const messages = {
            'happy': 'Great! We\'re happy to know that you\'re feeling happy today. Keep spreading that positive energy!',
            'sad': 'Thank you for sharing how you feel. Remember, it\'s okay to feel sad sometimes. We\'re here to support you.',
            'anxious': 'We appreciate you sharing your feelings. Anxiety can be challenging, but you\'re not alone. Consider trying some relaxation techniques.',
            'angry': 'Thank you for expressing your feelings. Anger is a natural emotion. Let us know if you\'d like some strategies to manage it.',
            'neutral': 'Thanks for checking in! Neutral days are normal too. Let us know if there\'s anything we can do to support you.'
        };
        
        title.textContent = 'Successfully Submitted!';
        message.textContent = messages[moodName] || 'Thank you for sharing your mood with us. We appreciate your honesty.';
        
        modal.classList.remove('hidden');
    }

    // Alert function
    function showAlert(message, type = 'info') {
        // Remove existing alerts
        document.querySelectorAll('.mood-alert').forEach(el => el.remove());
        
        // Create alert
        const alertEl = document.createElement('div');
        alertEl.className = `mood-alert fixed top-20 right-4 p-4 rounded-md shadow-lg z-50 ${
            type === 'error' ? 'bg-red-100 text-red-800 border-red-400' : 
            type === 'success' ? 'bg-green-100 text-green-800 border-green-400' : 
            'bg-blue-100 text-blue-800 border-blue-400'
        } border-l-4`;
        
        alertEl.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${
                    type === 'error' ? 'fa-exclamation-circle' :
                    type === 'success' ? 'fa-check-circle' :
                    'fa-info-circle'
                } mr-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(alertEl);
        setTimeout(() => {
            alertEl.style.transition = 'opacity 0.5s';
            alertEl.style.opacity = '0';
            setTimeout(() => alertEl.remove(), 500);
        }, 5000);
    }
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
