<?php
session_start();

// Restrict access to only admins
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_type'] !== 'admin') {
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
        
        $stmt = $conn->prepare("INSERT INTO community_blog_tbl (username, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $content);
        
        if ($stmt->execute()) {
            header("Location: community_blogadmin.php");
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
    <title>Community Blog – Admin View</title>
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
        <a class="flex items-center space-x-2 px-4 py-2 hover:text-cyan-200 transition" href="admin_dashboard.php">
            <lord-icon src="https://cdn.lordicon.com/hrjifpbq.json" trigger="hover" colors="primary:#ffffff" style="width:24px;height:24px"></lord-icon>
            <span>Profile</span>
        </a>
        <a class="flex items-center space-x-2 px-4 py-2 bg-blue-800 text-cyan-200 transition" href="community_blogadmin.php">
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
                <p class="text-gray-600 text-lg">Admin discussions and announcements</p>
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

                    // Check if post is deleted or pinned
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
                        // Normal post design with pin styling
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
        'panget', 'dugyot', 'pakyu', 'kingina', 'pakshet', 'ukininam',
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
            return true;
        }
        
        // Method 2: Check if text contains the base with substitutions
        var normalizedText = normalizeText(cleanText);
        if (normalizedText.includes(base)) {
            return true;
        }
        
        // Method 3: Check for partial matches (at least 70% of the word)
        if (base.length >= 3 && cleanText.length >= 3) {
            var partialMatch = findPartialMatch(cleanText, base);
            if (partialMatch > 0.7) {
                return true;
            }
        }
    }
    
    // Method 4: Direct bypass pattern detection (catch specific patterns)
    var directBypassPatterns = [
        'b!tc#', 'b!tch', 'b!tch#', 'b!tc', 'b!tch!', 'b!tch@', 'b!tch$',
        'sh!t#', 'sh!t@', 'sh!t$', 'sh!t!', 'sh!t*', 'sh!t1', 'sh!t0', 'sh*t#', 'sh*t@', 'sh*t$', 'sh*t!', 'sh*t*', 'sh*t1', 'sh*t0',
        'f!ck#', 'f!ck@', 'f!ck$', 'f!ck!', 'f!ck*', 'f!ck1', 'f!ck0', 'f*ck#', 'f*ck@', 'f*ck$', 'f*ck!', 'f*ck*', 'f*ck1', 'f*ck0',
        'd!mn#', 'd!mn@', 'd!mn$', 'd!mn!', 'd!mn*', 'd!mn1', 'd!mn0', 'd*mn#', 'd*mn@', 'd*mn$', 'd*mn!', 'd*mn*', 'd*mn1', 'd*mn0',
        'a$$#', 'a$$@', 'a$$!', 'a$$*', 'a$$1', 'a$$0', 'a*$$#', 'a*$$@', 'a*$$!', 'a*$$*', 'a*$$1', 'a*$$0',
        'f@ck#', 'f@ck$', 'f@ck!', 'f@ck*', 'f@ck1', 'f@ck0', 'f*ck#', 'f*ck$', 'f*ck!', 'f*ck*', 'f*ck1', 'f*ck0',
        'sh@t#', 'sh@t$', 'sh@t!', 'sh@t*', 'sh@t1', 'sh@t0', 'sh*t#', 'sh*t$', 'sh*t!', 'sh*t*', 'sh*t1', 'sh*t0',
        'b@tch#', 'b@tch$', 'b@tch!', 'b@tch*', 'b@tch1', 'b@tch0', 'b*tch#', 'b*tch$', 'b*tch!', 'b*tch*', 'b*tch1', 'b*tch0',
        'd@mn#', 'd@mn$', 'd@mn!', 'd@mn*', 'd@mn1', 'd@mn0', 'd*mn#', 'd*mn$', 'd*mn!', 'd*mn*', 'd*mn1', 'd*mn0',
        'f#ck!', 'f#ck@', 'f#ck$', 'f#ck*', 'f#ck1', 'f#ck0', 'f*ck!', 'f*ck@', 'f*ck$', 'f*ck*', 'f*ck1', 'f*ck0',
        'sh#t!', 'sh#t@', 'sh#t$', 'sh#t*', 'sh#t1', 'sh#t0', 'sh*t!', 'sh*t@', 'sh*t$', 'sh*t*', 'sh*t1', 'sh*t0', 
        'b#tch!', 'b#tch@', 'b#tch$', 'b#tch*', 'b#tch1', 'b#tch0', 'b*tch!', 'b*tch@', 'b*tch$', 'b*tch*', 'b*tch1', 'b*tch0',
        'd#mn!', 'd#mn@', 'd#mn$', 'd#mn*', 'd#mn1', 'd#mn0', 'd*mn!', 'd*mn@', 'd*mn$', 'd*mn*', 'd*mn1', 'd*mn0',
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
        'k!ll', 'k1ll', 'k!l1', 'k1l1', 'k!l!', 'k1l1', 'k!ll!', 'k1ll1',
        'd3@d', 'd3ad', 'd3@d', 'd3ad', 'd!3@d', 'd!3ad', 'd!3@d', 'd!3ad',
        'd3@th', 'd3ath', 'd3@th', 'd3ath', 'd!3@th', 'd!3ath', 'd!3@th', 'd!3ath',
        'd!3', 'd!e', 'd!3', 'd!e', 'd!3!', 'd!e!', 'd!3!', 'd!e!',
        'murd3r', 'murd3r', 'murd3r', 'murd3r', 'murd3r!', 'murd3r!', 'murd3r!', 'murd3r!',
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
    
    // Skip time-related patterns (AM/PM, dates, times)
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
    
    // Check if text contains time patterns - if so, skip digit profanity check
    var containsTimePattern = false;
    for (var t = 0; t < timePatterns.length; t++) {
        if (timePatterns[t].test(lowerText)) {
            containsTimePattern = true;
            break;
        }
    }
    
    // Additional check for common time/date words that should be whitelisted
    var timeWords = ['am', 'pm', 'january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december', 'testing', 'test'];
    var containsTimeWords = false;
    for (var w = 0; w < timeWords.length; w++) {
        if (lowerText.includes(timeWords[w])) {
            containsTimeWords = true;
            break;
        }
    }
    
    // Only check digit profanity if no time patterns or time words are detected
    if (!containsTimePattern && !containsTimeWords) {
        for (var o = 0; o < digitProfanity.length; o++) {
            if (lowerText.includes(digitProfanity[o])) {
                return true;
            }
        }
    }
    
    // Method 4.7: Check for digit patterns that might be profanity
    // Look for patterns like 8o8o, 8O8O, etc. (gago variations)
    if (!containsTimePattern && !containsTimeWords) {
        if (lowerText.match(/8[oO]8[oO]/) || lowerText.match(/8[oO]8[oO]/)) {
            return true;
        }
        
        // Check for leet speak patterns
        if (lowerText.match(/[lL][3eE][3eE][tT]/) || lowerText.match(/[lL]33[tT]/)) {
            return true;
        }
    }
    
    // Method 4.8: Backwards word detection
    // Check for reversed profanity words
    var profanityWords = [
        'shit', 'fuck', 'bitch', 'damn', 'ass', 'cunt', 'whore', 'dick', 'pussy', 'cock',
        'slut', 'retard', 'faggot', 'bastard', 'asshole', 'douche', 'piss', 'balls',
        'gago', 'bobo', 'tanga', 'puta', 'putangina', 'bayot', 'pokpok', 'tangina',
        'gagi', 'buwisit', 'putang-ina', 'tarantado', 'bastardo', 'kupal', 'sira-ulo',
        'burat', 'kipay', 'hinayupak', 'walangkwenta', 'ogag', 'obob', 'lukaret',
        'walanghiya', 'pekpek', 'puke', 'puki', 'demonyo', 'satanas', 'malandi',
        'betlog', 'logbet', 'bayag', 'yagballs', 'yagbols', 'kiffy', 'bilat',
        'panget', 'dugyot', 'pakyu', 'kingina', 'pakshet', 'ukininam', 'kan2t', 'kantot', 'kan2t', 'kantot', 'rape', 'r@pe', 'rap3', 'r@p3', 'r@ping', 'r@p!ng', 'r@p1ng', 'rap1ng', 'rap!ng', 'rapist', 'r@pist', 'r@p!st', 'r@p1st', 'r@pi$t', 'rapi$t', 'rap1$t', 'r@p!$t', 'rapi$t'
    ];
    
    // Check for backwards versions of profanity
    for (var p = 0; p < profanityWords.length; p++) {
        var word = profanityWords[p];
        var backwards = word.split('').reverse().join('');
        
        // Check if the text contains the backwards word
        if (lowerText.includes(backwards)) {
            return true;
        }
        
        // Check for backwards word with character substitutions
        var normalizedBackwards = normalizeText(backwards);
        if (normalizedBackwards.length >= 3 && calculateSimilarity(cleanText, normalizedBackwards) > 0.7) {
            return true;
        }
    }
    
    // Method 4.9: Check for mixed backwards/forwards patterns
    // Look for patterns like "tarub" (burat backwards) or "totnak" (kantot backwards)
    var backwardsPatterns = [
        'tarub', 'ratbu', 'turab', 'batur', // burat variations
        'totnak', 'tontak', 'totnac', 'tontac', // kantot variations
        'hsit', 'tihs', 'shti', 'htis', // shit variations
        'kcuf', 'fukc', 'kucf', 'cfuk', // fuck variations
        'hctib', 'tibhc', 'bithc', 'hbtci', // bitch variations
        'nmaD', 'dman', 'mdan', 'ndam', // damn variations
        'ssa', 'ass', 'sas', 'asa', // ass variations
        'tnuc', 'cunt', 'nctc', 'tcun', // cunt variations
        'erohw', 'whore', 'hrowe', 'rohew', // whore variations
        'kcid', 'dick', 'idkc', 'ckid', // dick variations
        'yssup', 'pussy', 'sypus', 'usysp', // pussy variations
        'kcco', 'cock', 'ockc', 'ccok', // cock variations
        'tuls', 'slut', 'lstu', 'tsul', // slut variations
        'dratre', 'retard', 'etradr', 'rdetra', // retard variations
        'toggaf', 'faggot', 'aggoft', 'ggafot', // faggot variations
        'dratsab', 'bastard', 'astradb', 'tsardab', // bastard variations
        'elohssa', 'asshole', 'lohssa', 'ssahelo', // asshole variations
        'xes', 'xse', 'sxe', 'esx', // sex variations
        'xex', 'x3x', 'x3s', 's3x', // sex with numbers
        'porn', 'pr0n', 'p0rn', 'p0r0n', // porn variations
        'xxx', 'x3x', 'xox', 'xoxo', // xxx variations
        'nude', 'nud3', 'nud3s', 'nud3z', // nude variations
        'naked', 'nak3d', 'nak3d', 'nak3d', // naked variations
        'boobs', 'b00bs', 'bo0bs', 'b00b5', // boobs variations
        'tits', 't1ts', 't1t5', 't1tz', 'ti te', 'tite', 't!t3', 't!ts', 't!t5', 't!tz', // tits variations
        'milf', 'm1lf', 'm1lph', 'm1lph', // milf variations
        'dildo', 'd1ldo', 'd1ld0', 'd1ld0', // dildo variations
        'orgasm', '0rgasm', '0rg4sm', '0rg4sm', // orgasm variations
        'horny', 'h0rny', 'h0rn1', 'h0rn1', // horny variations
        'fetish', 'f3tish', 'f3t1sh', 'f3t1sh', // fetish variations
        'jerk', 'j3rk', 'j3rck', 'j3rck', // jerk variations
        'wank', 'w4nk', 'w4nck', 'w4nck', // wank variations
        'masturbate', 'm4sturbate', 'm4sturb4te', 'm4sturb4te', // masturbate variations
        'penis', 'p3nis', 'p3n1s', 'p3n1s', // penis variations
        'vagina', 'v4gina', 'v4g1na', 'v4g1na', // vagina variations
        'breast', 'br3ast', 'br34st', 'br34st', // breast variations
        'nipple', 'n1pple', 'n1ppl3', 'n1ppl3', // nipple variations
        'clit', 'cl1t', 'cl1t0ris', 'cl1t0ris', // clit variations
        'anus', '4nus', '4n4l', '4n4l', // anus variations
        'gay', 'g4y', 'g4y', 'g4y', // gay variations
        'lesbian', 'l3sbian', 'l3sb14n', 'l3sb14n', // lesbian variations
        'bisexual', 'b1s3xual', 'b1s3xu4l', 'b1s3xu4l', // bisexual variations
        'transgender', 'tr4nsg3nd3r', 'tr4nsg3nd3r', 'tr4nsg3nd3r', // transgender variations
        'queer', 'qu33r', 'qu33r', 'qu33r', // queer variations
        'fag', 'f4g', 'f4gg0t', 'f4gg0t', // fag variations
        'dyke', 'd1k3', 'd1k3', 'd1k3', // dyke variations
        'tranny', 'tr4nny', 'tr4nn1', 'tr4nn1', // tranny variations
        'shemale', 'sh3m4l3', 'sh3m4l3', 'sh3m4l3', // shemale variations
        'hermaphrodite', 'h3rm4phr0d1t3', 'h3rm4phr0d1t3', 'h3rm4phr0d1t3' // hermaphrodite variations
    ];
    
    for (var q = 0; q < backwardsPatterns.length; q++) {
        if (lowerText.includes(backwardsPatterns[q])) {
            return true;
        }
    }
    
    // Method 5: Check for suspicious patterns
    if (isSuspiciousPattern(cleanText)) {
        return true;
    }
    
    return false;
}

// Calculate similarity between two strings (0-1 scale)
function calculateSimilarity(str1, str2) {
    if (str1.length === 0 || str2.length === 0) return 0;
    
    var longer = str1.length > str2.length ? str1 : str2;
    var shorter = str1.length > str2.length ? str2 : str1;
    
    if (longer.length === 0) return 1.0;
    
    var distance = levenshteinDistance(longer, shorter);
    return (longer.length - distance) / longer.length;
}

// Calculate Levenshtein distance between two strings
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

// Normalize text by replacing common substitutions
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
    
    // Remove repeated characters
    normalized = normalized.replace(/(.)\1+/g, '$1');
    
    return normalized;
}

// Find partial match ratio
function findPartialMatch(text, pattern) {
    var maxMatch = 0;
    var patternLength = pattern.length;
    
    for (var i = 0; i <= text.length - patternLength; i++) {
        var substring = text.substring(i, i + patternLength);
        var similarity = calculateSimilarity(substring, pattern);
        if (similarity > maxMatch) {
            maxMatch = similarity;
        }
    }
    
    return maxMatch;
}

// Check for suspicious patterns
function isSuspiciousPattern(text) {
    // Check for excessive repetition
    if (text.match(/(.)\1{4,}/)) {
        return true;
    }
    
    // Check for alternating patterns
    if (text.match(/[a-z0-9][^a-z0-9][a-z0-9][^a-z0-9]/)) {
        return true;
    }
    
    // Check for very long strings with mixed characters
    if (text.length > 10 && text.match(/[a-z].*[0-9].*[a-z]/)) {
        return true;
    }
    
    return false;
}

// Submit the thought after profanity check passes
function submitThought(thoughtsContent) {
    // Send an AJAX request to save the thought
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "submit_blog.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        if (xhr.status === 200) {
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
    };
    xhr.send("thoughts=" + encodeURIComponent(thoughtsContent));
}

// Delete post function for admin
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

// Toggle pin/unpin functionality for admins
function togglePin(postId, shouldPin) {
    console.log('togglePin called with postId:', postId, 'shouldPin:', shouldPin);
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

<?php include 'userfloatingicon.php'; ?>

<?php include 'footer.php'; ?>

</body>
</html>
