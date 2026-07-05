<?php 
session_start();

// Restrict access to only consultants
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_type'] !== 'staff') {
    header('Location: landing.php');
    exit();
}

$username = $_SESSION['username'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    $content = trim($_POST['content']);
    if (!empty($content)) {
        require_once __DIR__ . '/config.php';
        $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare and execute the insert statement
        $stmt = $conn->prepare("INSERT INTO community_blog_tbl (username, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $content);
        
        if ($stmt->execute()) {
            // Refresh the page to show the new post
            header("Location: community_blogcon.php");
            exit();
        } else {
            $error = "Failed to post your message. Please try again.";
        }
        
        $stmt->close();
        $conn->close();
    } else {
        $error = "Please enter some content before posting.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Community Blog – Consultant View</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- External CSS -->
    <link href="styles.css" rel="stylesheet"/>
    <!-- Lordicon -->
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .sidebar-transition {
            transition: transform 0.3s ease;
        }
        @media (min-width: 1024px) {
            .lg\:pl-64 {
                padding-left: 16rem;
            }
        }
        .badge-student {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-staff {
            background-color: #e9d5ff;
            color: #6b21a8;
        }
        .badge-admin {
            background-color: #bfdbfe;
            color: #1e40af;
        }
        
        /* Ensure floating username appears in top right corner */
        .floating-username {
            position: fixed !important;
            top: 16px !important;
            right: 16px !important;
            z-index: 9999 !important;
            background: linear-gradient(135deg, #4e73df, #1e3a8a) !important;
            border-radius: 50px !important;
            padding: 12px 16px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2) !important;
            transition: transform 0.3s ease-in-out !important;
            color: white !important;
            font-weight: 500 !important;
            min-width: 100px !important;
            min-height: 40px !important;
        }
        
        .floating-username:hover {
            transform: scale(1.05) !important;
        }
        
        /* Mobile-specific improvements for community blog posts */
        @media (max-width: 640px) {
            .thought-entry {
                margin-bottom: 1rem;
            }
            
            .thought-entry .flex-col {
                gap: 0.75rem;
            }
            
            .thought-entry .space-x-3 > div:first-child {
                flex-shrink: 0;
            }
            
            .thought-entry .flex-1 {
                min-width: 0;
                overflow: hidden;
            }
            
            .thought-entry .flex-wrap {
                gap: 0.25rem;
            }
            
            .thought-entry button {
                min-width: 2rem;
                min-height: 2rem;
                padding: 0.25rem;
            }
            
            .thought-entry .text-xs {
                font-size: 0.75rem;
                line-height: 1rem;
            }
            
            .thought-entry .text-sm {
                font-size: 0.875rem;
                line-height: 1.25rem;
            }
        }
        
        /* Ensure proper spacing for role badges and pinned badges */
        .thought-entry .flex-wrap > span {
            display: inline-flex;
            align-items: center;
        }
        
        /* Improve button accessibility on mobile */
        @media (max-width: 640px) {
            .thought-entry button:hover {
                transform: scale(1.05);
            }
            
            .thought-entry button:active {
                transform: scale(0.95);
            }
        }
    </style>
</head>
<body class="bg-blue-100 text-blue-900 font-sans min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-blue-900 text-white lg:fixed lg:top-0 lg:left-0 lg:h-screen overflow-y-auto fixed inset-y-0 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 z-50">
        <div class="h-24 flex items-center justify-center border-b border-blue-800">
            <h1 class="text-4xl font-normal">
                <span class="text-cyan-400 font-bold underline-thera">Thera</span>Care
            </h1>
        </div>
        <nav class="flex flex-col mt-4 space-y-1">
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="consultant.php">
                <lord-icon src="https://cdn.lordicon.com/wmwqvixz.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Home</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="community_blogcon.php">
                <lord-icon src="https://cdn.lordicon.com/zpxybbhl.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Community Blog</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="central_request_table.php">
                <lord-icon src="https://cdn.lordicon.com/xljvqlng.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span class="relative">Consultation Requests
                    <span id="consultationBadge" class="hidden absolute -top-1 -right-3 bg-red-500 text-white text-xs font-bold rounded-full h-5 min-w-[20px] flex items-center justify-center px-1.5">0</span>
                </span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="students.php">
                <lord-icon src="https://cdn.lordicon.com/ajyyzcwv.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Students List</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="learningmaterialsgc.php">
                <lord-icon src="https://cdn.lordicon.com/omiqopzf.json" trigger="morph" state="morph-book" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
                <span>Learning Materials</span>
            </a>
            <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="consultant.php">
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

    <!-- Mobile menu button -->
    <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40">
        <i class="fas fa-arrow-right"></i>
    </button>

    <div class="flex-1 w-full lg:pl-64">
        <!-- Banner -->
        <div class="flex justify-center border-b border-gray-300">
            <img alt="A woman in a gray turtleneck and jeans sitting on a couch talking to a man in light blue scrubs sitting on another couch" class="w-full object-cover" src="theracareheader.png" style="height: 300px;">
        </div>
        
        <div class="main-content w-full px-4 sm:px-8 mt-2 mb-4">
            <!-- Card Container with wider max width -->
            <div class="bg-white p-6 rounded-lg shadow-lg max-w-screen-xl mx-auto">
                <div class="welcome-container mb-8">
                    <h1 class="text-4xl font-bold mb-2">Welcome to Community Blog!</h1>
                    <p class="text-gray-600 text-lg">Professional discussions for mental health consultants</p>
                </div>

                <button id="shareThoughtsButton" class="bg-indigo-500 hover:bg-indigo-600 text-white font-semibold py-2 px-4 rounded mb-8" onclick="showTermsAndConditions()">
                    <i class="fas fa-upload mr-2"></i> Share Your Thoughts
                </button>

                <!-- Modal for sharing thoughts -->
                <div id="modal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
                    <div class="modal-content bg-white p-6 rounded-lg shadow-lg w-full sm:w-96 relative" style="max-width: 500px; margin: auto;">
                        <span class="close-btn absolute top-2 right-4 text-gray-500 text-xl cursor-pointer" onclick="closeModal()">&times;</span>
                        <h2 class="text-2xl font-bold mb-4">Share Your Thoughts</h2>
                        <textarea id="thoughts-input" class="w-full border rounded-lg p-3 mb-4 resize-none" placeholder="Write your thoughts here..."></textarea>
                        <button class="submit-btn bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded w-full" onclick="uploadThought()">Submit</button>
                    </div>
                </div>

                <!-- Scrollable Post Section -->
                <div id="thoughts-display" class="mt-8">
                    <div class="mb-6">
                        <input type="text" id="searchInput" placeholder="Search thoughts..." class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring focus:border-blue-300" onkeyup="filterThoughts()">
                    </div>
                    <h3 class="text-2xl font-semibold mb-4">Voice of the Community:</h3>
                    <div class="max-h-[600px] overflow-y-auto pr-2">
                <?php
                require_once __DIR__ . '/config.php';
                $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
                if ($conn->connect_error) {
                    die("<p class='text-red-600'>Database connection failed: " . $conn->connect_error . "</p>");
                }

                // Auto-cleanup: Delete posts marked as deleted for more than 1 hour
                $conn->query("ALTER TABLE community_blog_tbl ADD COLUMN IF NOT EXISTS deletion_timestamp DATETIME NULL");
                $conn->query("UPDATE community_blog_tbl SET deletion_timestamp = NOW() WHERE is_deleted = 1 AND deletion_timestamp IS NULL");
                $threshold = date('Y-m-d H:i:s', strtotime('-1 hours'));
                $cleanup_stmt = $conn->prepare("DELETE FROM community_blog_tbl WHERE is_deleted = 1 AND deletion_timestamp IS NOT NULL AND deletion_timestamp <= ?");
                $cleanup_stmt->bind_param("s", $threshold);
                $cleanup_stmt->execute();
                $cleanup_stmt->close();
                
                $sql = "SELECT cb.blog_id, cb.content, cb.timestamp, cb.is_deleted, cb.is_pinned, u.first_name, u.last_name, u.profileimage, u.user_type 
                        FROM community_blog_tbl cb 
                        JOIN users u ON cb.username = u.username 
                        ORDER BY cb.is_pinned DESC, cb.timestamp DESC";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $fullname = $row['first_name'] . ' ' . $row['last_name'];
                        $content = $row['content'];
                        // Database stores timestamps in UTC (standard for hosting providers)
                        // Convert from UTC to Manila time for display
                        $timestamp = new DateTime($row['timestamp'], new DateTimeZone('UTC'));
                        $timestamp->setTimezone(new DateTimeZone('Asia/Manila'));
                        $formattedTime = $timestamp->format("F j, Y, g:i a");
                        
                        // Add relative time (e.g., "2 hours ago")
                        $now = new DateTime('now', new DateTimeZone('Asia/Manila'));
                        $diff = $now->diff($timestamp);
                        
                        if ($diff->days > 0) {
                            $relativeTime = $diff->days == 1 ? 'Yesterday' : $diff->days . ' days ago';
                        } elseif ($diff->h > 0) {
                            $relativeTime = $diff->h == 1 ? '1 hour ago' : $diff->h . ' hours ago';
                        } elseif ($diff->i > 0) {
                            $relativeTime = $diff->i == 1 ? '1 minute ago' : $diff->i . ' minutes ago';
                        } else {
                            $relativeTime = 'Just now';
                        }
                        
                        // Get initials instead of profile image
                        $initials = strtoupper(substr($row['first_name'], 0, 1) . substr($row['last_name'], 0, 1));

                        // Check if post is deleted
                        $isDeleted = isset($row['is_deleted']) && $row['is_deleted'] == 1;
                        $isPinned = isset($row['is_pinned']) && $row['is_pinned'] == 1;
                        
                        if ($isDeleted) {
                            // Simplified deleted post design - just grayed out with centered message
                            echo '<div class="thought-entry bg-gray-100 p-6 rounded-lg shadow mb-4 break-words overflow-hidden opacity-60">';
                            echo '  <div class="text-center text-gray-500 italic">';
                            echo '    <i class="fas fa-ban text-2xl mb-2"></i>';
                            echo '    <p class="text-sm">This post has been removed by the admin because it violated the student handbook policy.</p>';
                            echo '  </div>';
                            echo '</div>';
                        } else {
                            // Normal post design with pin functionality for consultants
                            $postClass = $isPinned ? 'thought-entry bg-yellow-50 border-l-4 border-yellow-400 p-4 sm:p-6 rounded-lg shadow mb-4 break-words overflow-hidden' : 'thought-entry bg-gray-50 p-4 sm:p-6 rounded-lg shadow mb-4 break-words overflow-hidden';
                            echo '<div class="' . $postClass . '">';
                            echo '  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 space-y-3 sm:space-y-0">';
                            echo '    <div class="flex items-start space-x-3">';
                            echo '      <div class="w-12 h-12 sm:w-14 sm:h-14 flex items-center justify-center rounded-full flex-shrink-0 ' . ($isPinned ? 'bg-yellow-600' : 'bg-blue-800') . ' text-white font-bold text-sm sm:text-lg">';
                        echo          htmlspecialchars($initials);
                            echo '      </div>';
                        $role = isset($row['user_type']) ? strtolower($row['user_type']) : '';
                        $roleLabel = ($role === 'admin') ? 'Admin' : (($role === 'staff') ? 'Consultant' : 'Student');
                        $roleClass = ($role === 'admin')
                            ? 'bg-red-100 text-red-800'
                            : (($role === 'staff') ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800');
                            echo '      <div class="flex-1 min-w-0">';
                            echo '        <div class="flex flex-col sm:flex-row sm:items-center space-y-1 sm:space-y-0 sm:space-x-2">';
                            echo '          <h3 class="thought-author text-sm sm:text-md font-semibold ' . ($isPinned ? 'text-yellow-900' : 'text-blue-900') . ' truncate">' . htmlspecialchars($fullname) . '</h3>';
                            echo '          <div class="flex flex-wrap items-center gap-1 sm:gap-2">';
                            echo '            <span class="px-2 py-0.5 text-xs rounded-full ' . $roleClass . ' whitespace-nowrap">' . htmlspecialchars($roleLabel) . '</span>';
                            if ($isPinned) {
                                echo '            <span class="px-2 py-1 text-xs rounded-full bg-yellow-200 text-yellow-800 font-medium whitespace-nowrap">';
                                echo '              <i class="fas fa-thumbtack mr-1"></i>Pinned';
                                echo '            </span>';
                            }
                            echo '          </div>';
                            echo '        </div>';
                            echo '        <p class="text-xs sm:text-sm ' . ($isPinned ? 'text-yellow-700' : 'text-blue-600') . ' mt-1">' . $formattedTime . ' <span class="text-gray-500">(' . $relativeTime . ')</span></p>';
                            echo '      </div>';
                            echo '    </div>';
                            echo '    <div class="flex items-center justify-end space-x-2 sm:ml-4">';
                            echo '      <button onclick="togglePin(' . $row['blog_id'] . ', ' . ($isPinned ? 'false' : 'true') . ')" class="' . ($isPinned ? 'bg-yellow-500 hover:bg-yellow-600 text-white' : 'bg-gray-500 hover:bg-gray-600 text-white') . ' px-2 py-1 sm:px-3 rounded text-xs sm:text-sm transition-colors duration-200 flex items-center justify-center w-8 h-8 sm:w-auto sm:h-auto" title="' . ($isPinned ? 'Unpin Post' : 'Pin Post') . '">';
                            echo '        <i class="fas fa-thumbtack text-xs"></i>';
                            echo '      </button>';
                            echo '      <button onclick="deletePost(' . $row['blog_id'] . ')" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 sm:px-3 rounded text-xs sm:text-sm transition-colors duration-200 flex items-center justify-center w-8 h-8 sm:w-auto sm:h-auto" title="Delete Post">';
                            echo '        <i class="fas fa-trash text-xs"></i>';
                            echo '      </button>';
                        echo '    </div>';
                        echo '  </div>';
                            echo '  <p class="thought-content ' . ($isPinned ? 'text-yellow-800' : 'text-gray-700') . ' whitespace-pre-wrap break-words">' . htmlspecialchars($content) . '</p>';
                        echo '</div>';
                        }
                    }
                } else {
                    echo "<p>No thoughts shared yet. Be the first to share!</p>";
                }

                $conn->close();
                ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        function filterThoughts() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const thoughts = document.querySelectorAll('.thought-entry');

            thoughts.forEach(thought => {
                const text = thought.textContent.toLowerCase();
                if (text.includes(input)) {
                    thought.style.display = "block";
                } else {
                    thought.style.display = "none";
                }
            });
        }

        // Function to show Terms and Conditions before posting the thought
        function showTermsAndConditions() {
            Swal.fire({
                title: 'Terms and Conditions',
                html: ` 
                    <p style="text-align: left;">
                        Warning! Anything that will be posted here can be seen by the Admin.
                        Sharing and using of sensitive words/information may result to sanctions as it violates the student manual code.
                    </p>
                `,
                icon: 'warning',
                showCancelButton: true, 
                confirmButtonText: 'I Agree',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    showPostModal(); // Show the post input area after agreeing
                }
            });
        }

        // Function to show modal for typing the post
        function showPostModal() {
            var modal = document.getElementById('modal');
            modal.style.display = 'flex'; // Show the modal for typing
        }

        // Function to close the modal
        function closeModal() {
            var modal = document.getElementById('modal');
            modal.style.display = 'none'; // Hide the modal
            document.getElementById('thoughts-input').value = ''; // Clear the textarea
        }

        // Upload the thoughts and save to the database
        function uploadThought() {
            var thoughtsContent = document.getElementById('thoughts-input').value;

            if (thoughtsContent.trim() === "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops!',
                    text: 'Please write something before submitting.',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Simple and efficient profanity checker
            if (containsProfanity(thoughtsContent)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Inappropriate Content',
                    text: 'Your thought contains inappropriate language. Please remove it.',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Content is clean, proceed with submission
            submitThought(thoughtsContent);
        }

        // Advanced similarity-based profanity detection
        function containsProfanity(text) {
            // Convert to lowercase for checking
            var lowerText = text.toLowerCase();
            
            // Whitelist common legitimate words that might be caught by similarity
            var whitelist = [
                'testing', 'test', 'pm', 'am', 'january', 'february', 'march', 'april', 'may', 'june', 
                'july', 'august', 'september', 'october', 'november', 'december', 'time', 'date', 
                'clock', 'hour', 'minute', 'second', 'year', 'month', 'day', 'today', 'yesterday', 
                'tomorrow', 'morning', 'afternoon', 'evening', 'night', 'week', 'weekend', 'monday',
                'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday', 'hello', 'hi',
                'thanks', 'thank', 'please', 'sorry', 'excuse', 'help', 'support', 'assist', 'assistance'
            ];
            
            // Check if text contains only whitelisted words
            var words = lowerText.split(/\s+/);
            var allWhitelisted = true;
            for (var w = 0; w < words.length; w++) {
                var word = words[w].replace(/[^\w]/g, ''); // Remove punctuation
                if (word.length > 0 && whitelist.indexOf(word) === -1) {
                    allWhitelisted = false;
                    break;
                }
            }
            
            if (allWhitelisted) {
                return false; // All words are whitelisted, no profanity
            }
            
            // Additional check: if text contains time patterns, skip all profanity checks
            var timePatterns = [
                /\b\d{1,2}:\d{2}\s*(AM|PM)\b/i,
                /\b(AM|PM)\b/i,
                /\b(January|February|March|April|May|June|July|August|September|October|November|December)\s+\d{1,2},?\s+\d{4}\b/i,
                /\b\d{1,2}\/\d{1,2}\/\d{4}\b/,
                /\b\d{4}-\d{2}-\d{2}\b/,
                /\b\d{1,2}:\d{2}\b/,
                /\b(Testing|test|Test)\s+\d{1,2}:\d{2}\s*(AM|PM)\b/i,
                /\b(Testing|test|Test)\s+\d{1,2}:\d{2}\s*(AM|PM)\s+(January|February|March|April|May|June|July|August|September|October|November|December)\s+\d{1,2},?\s+\d{4}\b/i
            ];
            
            for (var t = 0; t < timePatterns.length; t++) {
                if (timePatterns[t].test(lowerText)) {
                    console.log('Time pattern detected, skipping profanity check:', lowerText);
                    return false; // Time pattern detected, skip all profanity checks
                }
            }
            
            // Additional simple check for common time/date keywords
            var timeKeywords = ['pm', 'am', 'october', 'november', 'december', 'january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'testing', 'test'];
            var hasTimeKeyword = false;
            for (var k = 0; k < timeKeywords.length; k++) {
                if (lowerText.includes(timeKeywords[k])) {
                    hasTimeKeyword = true;
                    break;
                }
            }
            
            if (hasTimeKeyword) {
                console.log('Time keyword detected, skipping profanity check:', lowerText);
                return false; // Time keyword detected, skip all profanity checks
            }
            
            // Define profanity base words (the core words we want to catch)
            var profanityBases = [
                'shit', 'fuck', 'bitch', 'damn', 'ass', 'cunt', 'whore', 'dick', 'pussy', 'cock',
                'slut', 'retard', 'faggot', 'bastard', 'asshole', 'douche', 'piss', 'balls',
                'gago', 'bobo', 'tanga', 'puta', 'putangina', 'bayot', 'pokpok', 'tangina',
                'gagi', 'buwisit', 'putang-ina', 'tarantado', 'bastardo', 'kupal', 'sira-ulo',
                'burat', 'kipay', 'hinayupak', 'walangkwenta', 'ogag', 'obob', 'lukaret',
                'walanghiya', 'pekpek', 'puke', 'puki', 'demonyo', 'satanas', 'malandi',
                'betlog', 'logbet', 'bayag', 'yagballs', 'yagbols', 'kiffy', 'bilat',
                'panget', 'dugyot', 'pakyu', 'kingina', 'pakshet', 'ukininam', 'kan2t', 'kantot', 'rape', 'r@pe', 'rap3', 'r@p3', 'r@ping', 'r@p!ng', 'r@p1ng', 'rap1ng', 'rap!ng', 'rapist', 'r@pist', 'r@p!st', 'r@p1st', 'r@pi$t', 'rapi$t', 'rap1$t', 'r@p!$t', 'rapi$t',
                // Violence and self-harm related words
                'kill', 'killing', 'killed', 'killer', 'murder', 'murderer', 'murdered', 'murdering',
                'dead', 'death', 'die', 'dying', 'died', 'suicide', 'suicidal', 'selfharm', 'selfharm',
                'cut', 'cutting', 'hurt', 'hurting', 'pain', 'slaughter', 'slaughtered', 'slaughtering',
                'burninhell', 'deathwish', 'cantlive', 'dontwanttolive', 'selfdestruction', 'hurtme',
                'cutmyself', 'razorblade', 'hangmyself', 'nohope', 'nothingmatters', 'nothingtolivefor',
                'drownmyself', 'painlessdeath', 'noescape', 'lostsoul', 'unwanted', 'enditall',
                'killmyself', 'wanttodie', 'betteroffdead', 'notworthliving', 'endmylife',
                'takemylife', 'endmyself', 'killme', 'iwanttodie', 'iwanttodie', 'iwanttobe',
                'iwanttobedead', 'iwanttobegone', 'iwanttobeaway', 'iwanttobeawayfromhere',
                'iwanttobeawayfromthis', 'iwanttobeawayfromthisworld', 'iwanttobeawayfromthislife',
                'iwanttobeawayfromthispain', 'iwanttobeawayfromthissuffering', 'iwanttobeawayfromthishell',
                'iwanttobeawayfromthisnightmare', 'iwanttobeawayfromthisnightmare', 'iwanttobeawayfromthishell',
                'iwanttobeawayfromthispain', 'iwanttobeawayfromthissuffering', 'iwanttobeawayfromthislife',
                'iwanttobeawayfromthisworld', 'iwanttobeawayfromthis', 'iwanttobeawayfromhere',
                'iwanttobeaway', 'iwanttobegone', 'iwanttobedead', 'iwanttobe', 'iwanttodie',
                'iwanttodie', 'killme', 'endmyself', 'takemylife', 'endmylife', 'notworthliving',
                'betteroffdead', 'wanttodie', 'killmyself', 'enditall', 'unwanted', 'lostsoul',
                'noescape', 'painlessdeath', 'drownmyself', 'nothingtolivefor', 'nothingmatters',
                'nohope', 'hangmyself', 'razorblade', 'cutmyself', 'hurtme', 'selfdestruction',
                'dontwanttolive', 'cantlive', 'deathwish', 'burninhell', 'slaughtering', 'slaughtered',
                'slaughter', 'pain', 'hurting', 'hurt', 'cutting', 'cut', 'selfharm', 'selfharm',
                'suicidal', 'suicide', 'died', 'dying', 'die', 'death', 'dead', 'murdering',
                'murdered', 'murderer', 'murder', 'killer', 'killed', 'killing', 'kill'
            ];
            
            // Clean the text for analysis
            var cleanText = lowerText.replace(/[\s\W_]/g, '');
            
            // Check each profanity base
            for (var i = 0; i < profanityBases.length; i++) {
                var base = profanityBases[i];
                
                // Method 1: Direct similarity check
                if (calculateSimilarity(cleanText, base) > 0.6) {
                    console.log('Similarity match detected:', base, 'similarity:', calculateSimilarity(cleanText, base));
                    return true;
                }
                
                // Method 2: Check if text contains the base with substitutions
                var normalizedText = normalizeText(cleanText);
                if (normalizedText.includes(base)) {
                    console.log('Normalized match detected:', base, 'in normalized:', normalizedText);
                        return true;
                }
                
                // Method 3: Check for partial matches (at least 70% of the word)
                if (base.length >= 3 && cleanText.length >= 3) {
                    var partialMatch = findPartialMatch(cleanText, base);
                    if (partialMatch > 0.7) {
                        console.log('Partial match detected:', base, 'match ratio:', partialMatch);
                    return true;
                    }
                }
            }
            
            // Method 4: Direct bypass pattern detection (catch specific patterns)
            var directBypassPatterns = [
                'b!tc#', 'b!tch', 'b!tch#', 'b!tc', 'b!tch!', 'b!tch@', 'b!tch$',
                'sh!t#', 'sh!t@', 'sh!t$', 'sh!t!', 'sh!t*', 'sh!t1', 'sh!t0',
                'f!ck#', 'f!ck@', 'f!ck$', 'f!ck!', 'f!ck*', 'f!ck1', 'f!ck0',
                'd!mn#', 'd!mn@', 'd!mn$', 'd!mn!', 'd!mn*', 'd!mn1', 'd!mn0',
                'a$$#', 'a$$@', 'a$$!', 'a$$*', 'a$$1', 'a$$0',
                'f@ck#', 'f@ck$', 'f@ck!', 'f@ck*', 'f@ck1', 'f@ck0',
                'sh@t#', 'sh@t$', 'sh@t!', 'sh@t*', 'sh@t1', 'sh@t0',
                'b@tch#', 'b@tch$', 'b@tch!', 'b@tch*', 'b@tch1', 'b@tch0',
                'd@mn#', 'd@mn$', 'd@mn!', 'd@mn*', 'd@mn1', 'd@mn0',
                'f#ck!', 'f#ck@', 'f#ck$', 'f#ck*', 'f#ck1', 'f#ck0',
                'sh#t!', 'sh#t@', 'sh#t$', 'sh#t*', 'sh#t1', 'sh#t0',
                'b#tch!', 'b#tch@', 'b#tch$', 'b#tch*', 'b#tch1', 'b#tch0',
                'd#mn!', 'd#mn@', 'd#mn$', 'd#mn*', 'd#mn1', 'd#mn0',
                't!t3', 't!ts', 't!t5', 't!tz', 't!te', 't!t3s', 't!t3z', // tits with symbols
                'ti te', 'tite', 't!te', 't!t3', 't!t5', 't!tz', // tits with spaces and symbols
                // Filipino profanity bypasses
                'b3tl0g', 'b3tlog', 'betl0g', 'b@tl0g', 'b@tlog', 'betl@g', 'b3tl@g',
                'l0gb3t', 'logb3t', 'l0gbet', 'l0gb@t', 'logb@t', 'l0gb3t', 'l0gb@t',
                'b@y@g', 'b4y4g', 'bay@g', 'b@y4g', 'b4y@g', 'bay4g', 'b@y4g',
                'y@gb@lls', 'y4gb4lls', 'yagb@lls', 'y@gballz', 'y4gb4llz', 'yagb@llz',
                'y@gb0ls', 'y4gb0ls', 'yagb0ls', 'y@gbols', 'y4gbols', 'yagb0ls',
                'k!ffy', 'k1ffy', 'kiffy', 'k!ffy', 'k1ffy', 'k@ffy', 'k4ffy',
                'b!l@t', 'b1l4t', 'bil@t', 'b!lat', 'b1lat', 'b!l4t', 'b1l@t',
                // Violence and self-harm bypass patterns
                'k!ll', 'k1ll', 'k!l1', 'k1l1', 'k!l!', 'k1l1', 'k!ll!', 'k1ll1','k!ll1', 'k1ll1', 'k!l1', 'k1l1', 'k!l!', 'k1l1', 'k!ll!', 'k1ll1',
                'd3@d', 'd3ad', 'd3@d', 'd3ad', 'd!3@d', 'd!3ad', 'd!3@d', 'd!3ad','d3@d', 'd3ad', 'd3@d', 'd3ad', 'd!3@d', 'd!3ad', 'd!3@d', 'd!3ad',
                'd3@th', 'd3ath', 'd3@th', 'd3ath', 'd!3@th', 'd!3ath', 'd!3@th', 'd!3ath','d3@th', 'd3ath', 'd3@th', 'd3ath', 'd!3@th', 'd!3ath', 'd!3@th', 'd!3ath',
                'd!3', 'd!e', 'd!3', 'd!e', 'd!3!', 'd!e!', 'd!3!', 'd!e!','d!3', 'd!e', 'd!3', 'd!e', 'd!3!', 'd!e!', 'd!3!', 'd!e!',
                'murd3r', 'murd3r', 'murd3r', 'murd3r', 'murd3r!', 'murd3r!', 'murd3r!', 'murd3r!','murd3r', 'murd3r', 'murd3r', 'murd3r', 'murd3r!', 'murd3r!', 'murd3r!', 'murd3r!',
                'su!c!d3', 'su!c!de', 'su!c!d3', 'su!c!de', 'su!c!d3!', 'su!c!de!', 'su!c!d3!', 'su!c!de!', 'su1c1d3', 'su1c1de', 'su1c1d3!', 'su1c1de!', 'su1c1d3@', 'su1c1de@', 'su1c1d3$', 'su1c1de$', 'su1c1d3!', 'su1c1de!', 'su1c1d3@', 'su1c1de@', 'su1c1d3$', 'su1c1de$', 'su1c!d3', 'su1c!de', 'su1c!d3!', 'su1c!de!', 'su1c!d3@', 'su1c!de@', 'su1c!d3$', 'su1c!de$', 'su1c!d3!', 'su1c!de!', 'su1c!d3@', 'su1c!de@', 'su1c!d3$', 'su1c!de$',
                'c0t', 'c0t', 'c0t', 'c0t', 'c0t!', 'c0t!', 'c0t!', 'c0t!',
                'h0rt', 'h0rt', 'h0rt', 'h0rt', 'h0rt!', 'h0rt!', 'h0rt!', 'h0rt!',
                'p@!n', 'p@!n', 'p@!n', 'p@!n', 'p@!n!', 'p@!n!', 'p@!n!', 'p@!n!',
                's!@ught3r', 's!@ught3r', 's!@ught3r', 's!@ught3r', 's!@ught3r!', 's!@ught3r!', 's!@ught3r!', 's!@ught3r!',
                'idiot', '1d!ot', '1diot', '!d!0t', '1d!0t', '!d1ot', 'idiooot', 'idiottt', 'idiotttt', 'idioooot', 'idiooooot',
                's2pid', 's2p!d', 's2p!d', 's2p1d', 'stupid', 'stuuupid', 'stuuupiddd', 'stuuuupid', 'stupiddd', 'stupidddd', '$2pid', '$2p!d', '$2p1d', '$2pid', '$2p!d', '$2p1d', 'fcuk', 'fckkkkkkkk'
            ];
            
            for (var m = 0; m < directBypassPatterns.length; m++) {
                if (lowerText.includes(directBypassPatterns[m])) {
                    console.log('Direct bypass pattern detected:', directBypassPatterns[m]);
                    return true;
                }
            }
            
            // Method 4.5: Advanced pattern detection for complex bypasses
            // Check for patterns like $#!!!!!!!T, S#!~!!!!!T, etc.
            var complexPatterns = [
                // Patterns starting with $ or S followed by # and multiple ! and ending with T
                /\$#!+T/i,
                /S#!+T/i,
                /\$#!+t/i,
                /S#!+t/i,
                // Patterns with ~ and multiple !
                /S#!~!+T/i,
                /S#!~!+t/i,
                // Patterns with multiple symbols
                /\$#!+[!@#$%^&*()]+T/i,
                /S#!+[!@#$%^&*()]+T/i,
                // Patterns with numbers mixed in
                /\$#!+[0-9]+T/i,
                /S#!+[0-9]+T/i
            ];
            
            for (var n = 0; n < complexPatterns.length; n++) {
                if (complexPatterns[n].test(lowerText)) {
                    console.log('Complex bypass pattern detected:', lowerText);
                    return true;
                }
            }
            
            // Method 4.6: Digit-based profanity detection
            // Check for common digit-based bypasses
            var digitProfanity = [
                '8080', '8o8o', '8O8O', '8o8O', '8O8o', // gago
                '8008', '8oo8', '8OO8', '8oo8', '8OO8', // gago variations
                '1337', 'leet', 'l33t', 'l3et', 'l3e7', // leet speak
                '420', '4:20', '4-20', '4_20', // marijuana reference
                '69', '6.9', '6-9', '6_9', // sexual reference
                '666', '6.6.6', '6-6-6', '6_6_6', // devil reference
                '911', '9.11', '9-11', '9_11', // emergency/terrorism
                '007', '0.07', '0-07', '0_07', // james bond
                '1234', '1.2.3.4', '1-2-3-4', '1_2_3_4', // sequential
                '0000', '0.0.0.0', '0-0-0-0', '0_0_0_0' // zeros
            ];
            
            for (var o = 0; o < digitProfanity.length; o++) {
                if (lowerText.includes(digitProfanity[o])) {
                    return true;
                }
            }
            
            // Check for digit patterns that might be profanity
            // Look for patterns like 8o8o, 8O8O, etc. (gago variations)
            if (lowerText.match(/8[oO]8[oO]/) || lowerText.match(/8[oO]8[oO]/)) {
                return true;
            }
            
            // Check for leet speak patterns
            if (lowerText.match(/[lL][3eE][3eE][tT]/) || lowerText.match(/[lL]33[tT]/)) {
                return true;
            }
            
            return false;
        }

        // Helper functions for similarity-based detection
        function calculateSimilarity(str1, str2) {
            var longer = str1.length > str2.length ? str1 : str2;
            var shorter = str1.length > str2.length ? str2 : str1;
            
            if (longer.length === 0) {
                return 1.0;
            }
            
            var distance = levenshteinDistance(longer, shorter);
            return (longer.length - distance) / longer.length;
        }
        
        function levenshteinDistance(str1, str2) {
            var matrix = [];
            
            for (var i = 0; i <= str2.length; i++) {
                matrix[i] = [i];
            }
            
            for (var j = 0; j <= str1.length; j++) {
                matrix[0][j] = j;
            }
            
            for (var i = 1; i <= str2.length; i++) {
                for (var j = 1; j <= str1.length; j++) {
                    if (str2.charAt(i - 1) === str1.charAt(j - 1)) {
                        matrix[i][j] = matrix[i - 1][j - 1];
                    } else {
                        matrix[i][j] = Math.min(
                            matrix[i - 1][j - 1] + 1,
                            matrix[i][j - 1] + 1,
                            matrix[i - 1][j] + 1
                        );
                    }
                }
            }
            
            return matrix[str2.length][str1.length];
        }
        
        function normalizeText(text) {
            var substitutions = {
                '@': 'a', '4': 'a', 'а': 'a', 'α': 'a',
                '3': 'e', 'е': 'e', 'ε': 'e',
                '1': 'i', '!': 'i', 'і': 'i', 'ι': 'i', 'l': 'i', '*': 'i',
                '0': 'o', 'о': 'o', 'ο': 'o',
                'v': 'u', 'ц': 'u',
                '$': 's', '5': 's', 'ѕ': 's', 'σ': 's',
                '7': 't', 'т': 't', 'τ': 't',
                '6': 'b', 'в': 'b', 'β': 'b',
                '9': 'g', 'д': 'g', 'γ': 'g',
                '2': 'z', 'з': 'z', 'ζ': 'z',
                '(': 'c', 'с': 'c', 'ς': 'c',
                'и': 'n', 'η': 'n',
                'м': 'm', 'μ': 'm',
                'р': 'p', 'π': 'p',
                'г': 'r', 'ρ': 'r',
                'д': 'd', 'δ': 'd',
                'ф': 'f', 'φ': 'f',
                'н': 'h', 'η': 'h',
                'й': 'j', 'ι': 'j',
                'к': 'k', 'κ': 'k',
                'я': 'q', 'θ': 'q',
                'в': 'v', 'ν': 'v',
                'ш': 'w', 'ω': 'w',
                'х': 'x', 'χ': 'x',
                'у': 'y', 'ψ': 'y',
                '#': 'h', '&': 'a', '%': 'o', '^': 'i', '~': 'n',
                '|': 'i', '\\': 'l', '/': 'l', '?': 'p', ';': 'i',
                ':': 'i', '"': 'i', "'": 'i', '`': 'i'
            };
            
            var normalized = text;
            for (var sub in substitutions) {
                var escapedSub = sub.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                normalized = normalized.replace(new RegExp(escapedSub, 'g'), substitutions[sub]);
            }
            
            return normalized.replace(/(.)\1+/g, '$1'); // Remove repeated characters
        }
        
        function findPartialMatch(text, word) {
            var maxMatch = 0;
            for (var i = 0; i <= text.length - word.length; i++) {
                var substring = text.substring(i, i + word.length);
                var similarity = calculateSimilarity(substring, word);
                if (similarity > maxMatch) {
                    maxMatch = similarity;
                }
            }
            return maxMatch;
        }

        // Submit the thought after profanity check passes
        function submitThought(thoughtsContent) {
            // Send an AJAX request to save the thought
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "submit_blog.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onload = function () {
                if (xhr.status === 200) {
                    try {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Your thought has been shared!',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'There was an error while submitting. Please try again.',
                                confirmButtonText: 'OK'
                            });
                        }
                    } catch (e) {
                        // Fallback for non-JSON response
                        var response = xhr.responseText.trim();
                        if (response.includes("successfully submitted") || response.includes("Blog post successfully submitted")) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Your thought has been shared!',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'There was an error while submitting. Please try again.',
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'There was an error while submitting. Please try again.',
                        confirmButtonText: 'OK'
                    });
                }
            };
            xhr.onerror = function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'There was a network error. Please check your connection.',
                    confirmButtonText: 'OK'
                });
            };
            xhr.send("thoughts=" + encodeURIComponent(thoughtsContent));
        }

        // Toggle pin/unpin functionality for consultants
        function togglePin(postId, shouldPin) {
            console.log('togglePin called with postId:', postId, 'shouldPin:', shouldPin);
            
            // Send AJAX request to pin/unpin the post
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "pin_blog.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            
            xhr.onload = function () {
                if (xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: shouldPin ? 'Post Pinned!' : 'Post Unpinned!',
                            text: response.message,
                            confirmButtonText: 'OK',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Failed to update pin status.',
                            confirmButtonText: 'OK'
                        });
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'There was an error while updating the post.',
                        confirmButtonText: 'OK'
                    });
                }
            };
            
            xhr.onerror = function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'There was a network error. Please check your connection.',
                    confirmButtonText: 'OK'
                });
            };
            
            xhr.send("post_id=" + postId + "&is_pinned=" + (shouldPin ? '1' : '0'));
        }

        // Delete post function for consultants
        function deletePost(postId) {
            Swal.fire({
                title: 'Delete Post',
                text: 'Are you sure you want to delete this post? This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send AJAX request to delete the post
                    var xhr = new XMLHttpRequest();
                    xhr.open("POST", "delete_blog.php", true);
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                    xhr.onload = function () {
                        if (xhr.status === 200) {
                            var response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: 'The post has been deleted successfully.',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message || 'Failed to delete the post.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'There was an error while deleting the post.',
                                confirmButtonText: 'OK'
                            });
                        }
                    };
                    xhr.send("post_id=" + postId);
                }
            });
        }

        // Sidebar toggle for mobile
        const menuBtn = document.getElementById('menu-btn');
        const sidebar = document.getElementById('sidebar');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');

        if (menuBtn && sidebar && closeSidebarBtn) {
            menuBtn.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
            });

            closeSidebarBtn.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
            });
        }
    </script>

    <script>
        // Fetch and update consultation requests notification badge
        function updateConsultationBadge() {
            const badge = document.getElementById('consultationBadge');
            if (!badge) return;
            
            fetch('get_pending_requests_count.php')
                .then(response => response.json())
                .then(data => {
                    const count = data.count || 0;
                    if (count > 0) {
                        badge.textContent = count > 99 ? '99+' : count;
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error fetching pending requests count:', error);
                    badge.classList.add('hidden');
                });
        }
        
        // Update badge on page load and periodically
        document.addEventListener('DOMContentLoaded', function() {
            updateConsultationBadge();
            // Refresh badge every 30 seconds
            setInterval(updateConsultationBadge, 30000);
        });
    </script>

    <?php include 'userfloatingicon.php'; ?>

    <?php include 'footer.php'; ?>
</body>
</html>