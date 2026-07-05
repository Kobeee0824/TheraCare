<?php
session_start();
require_once __DIR__ . '/config.php';

// Set timezone to Philippines
date_default_timezone_set('Asia/Manila');

// Restrict to staff (consultants)
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: landing.php");
    exit();
}

// DB connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// Handle POST submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $source = trim($_POST['source']);
    $material_type = $_POST['material_type'];
    $copyright_agreement = isset($_POST['copyright_agreement']) ? 1 : 0;
    
    // Get uploader name from database
    $uploader_name = 'Unknown Consultant';
    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        $user_stmt = $conn->prepare("SELECT first_name, last_name FROM users WHERE username = ?");
        $user_stmt->bind_param("s", $username);
        $user_stmt->execute();
        $user_result = $user_stmt->get_result();
        if ($user_row = $user_result->fetch_assoc()) {
            $uploader_name = trim($user_row['first_name'] . ' ' . $user_row['last_name']);
        }
        $user_stmt->close();
    }
    
    $file_path = "";
    $thumbnail = null;

    // Allowed extensions
    $allowed_ext = ['pdf','doc','docx','ppt','pptx','jpg','jpeg','png','mp3','mp4'];

    // Handle file upload
    if ($material_type === 'file' && isset($_FILES['upload_file']) && $_FILES['upload_file']['error'] === 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES['upload_file']['name']);
        $targetFile = $targetDir . $fileName;

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed_ext)) {
            if (move_uploaded_file($_FILES['upload_file']['tmp_name'], $targetFile)) {
                $file_path = $targetFile;
                
                // Basic copyright scanning
                $copyrightIssues = scanFileForCopyright($targetFile, $fileName);
                if (!empty($copyrightIssues)) {
                    // Log for admin review
                    error_log("Copyright warning for file: " . $fileName . " - " . implode(", ", $copyrightIssues));
                }
            }
        }

        // Optional thumbnail for file
        if (isset($_FILES['file_thumbnail']) && $_FILES['file_thumbnail']['error'] === 0) {
            $thumbName = time() . "_thumb_" . basename($_FILES['file_thumbnail']['name']);
            $thumbFile = $targetDir . $thumbName;
            if (move_uploaded_file($_FILES['file_thumbnail']['tmp_name'], $thumbFile)) {
                $thumbnail = $thumbFile;
            }
        }
    }

    // YouTube link
    if ($material_type === 'youtube') {
        $youtube_url = trim($_POST['youtube_link']);
        if (preg_match('/youtu\.be\/([^\?&]+)/', $youtube_url, $matches)) {
            $file_path = "https://www.youtube.com/embed/" . $matches[1];
        } elseif (preg_match('/v=([^\?&]+)/', $youtube_url, $matches)) {
            $file_path = "https://www.youtube.com/embed/" . $matches[1];
        } else {
            $file_path = $youtube_url;
        }
    }

    // Article link + thumbnail
    if ($material_type === 'article') {
        $file_path = trim($_POST['article_link']);

        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === 0) {
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $fileName = time() . "_" . basename($_FILES['thumbnail']['name']);
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $targetFile)) {
                $thumbnail = $targetFile;
            }
        }
    }

    // Insert into DB
    if (!empty($file_path)) {
        // Set timezone before getting current time
        date_default_timezone_set('Asia/Manila');
        $current_time = date('Y-m-d H:i:s');
        
        $stmt = $conn->prepare("INSERT INTO learning_materials 
            (title, description, file_path, material_type, thumbnail, source, copyright_agreement, uploader_name, upload_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssiss", $title, $description, $file_path, $material_type, $thumbnail, $source, $copyright_agreement, $uploader_name, $current_time);
        if ($stmt->execute()) {
            header("Location: learningmaterialsgc.php?status=success");
            exit();
        } else {
            header("Location: learningmaterialsgc.php?status=error");
            exit();
        }
    }
}

// Simple copyright scanning function
function scanFileForCopyright($filePath, $fileName) {
    $issues = [];
    
    // Check file size (very large files might be copyrighted content)
    $fileSize = filesize($filePath);
    if ($fileSize > 25 * 1024 * 1024) { // 25MB
        $issues[] = "Large file size (" . round($fileSize / 1024 / 1024, 2) . "MB) - verify you have rights to share";
    }
    
    // Check for common copyrighted content indicators in filename
    $suspiciousPatterns = [
        'textbook', 'manual', 'handbook', 'course', 'training', 'certification',
        'premium', 'pro', 'professional', 'commercial'
    ];
    
    $fileNameLower = strtolower($fileName);
    foreach ($suspiciousPatterns as $pattern) {
        if (strpos($fileNameLower, $pattern) !== false) {
            $issues[] = "Filename suggests commercial/educational content - verify copyright status";
            break;
        }
    }
    
    // For PDF files, do basic content scanning
    if (strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) === 'pdf') {
        $content = file_get_contents($filePath);
        $copyrightPatterns = [
            'copyright', '©', 'all rights reserved', 'proprietary',
            'confidential', 'restricted', 'do not distribute'
        ];
        
        foreach ($copyrightPatterns as $pattern) {
            if (stripos($content, $pattern) !== false) {
                $issues[] = "File contains copyright notices";
                break;
            }
        }
    }
    
    return $issues;
}

// Get current user's full name for comparison
$current_username = $_SESSION['username'];
$current_user_fullname = 'Unknown Consultant';
$user_stmt = $conn->prepare("SELECT first_name, last_name FROM users WHERE username = ?");
$user_stmt->bind_param("s", $current_username);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
if ($user_row = $user_result->fetch_assoc()) {
    $current_user_fullname = trim($user_row['first_name'] . ' ' . $user_row['last_name']);
}
$user_stmt->close();

// Fetch materials
$result = $conn->query("SELECT * FROM learning_materials ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>Consultant Learning Materials – TheraCare</title>

    <!-- CDN Links (CSS) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <!-- External CSS -->
    <link href="styles.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
/* From Uiverse.io by Codecite */
.btn {
  transition: all 0.3s ease-in-out;
  font-family: "Dosis", sans-serif;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background-image: linear-gradient(135deg, #feb692 0%, #ea5455 100%);
  box-shadow: 0 20px 30px -6px rgba(238, 103, 97, 0.5);
  outline: none;
  cursor: pointer;
  border: none;
  font-size: 18px;
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
}
.btn:hover {
  transform: translateY(3px);
  box-shadow: none;
}
.btn:active {
  opacity: 0.5;
}

/* Custom scrollbar styling */
.scrollbar-thin {
  scrollbar-width: thin;
}

.scrollbar-thin::-webkit-scrollbar {
  width: 8px;
}

.scrollbar-thin::-webkit-scrollbar-track {
  background: #e0f2fe;
  border-radius: 4px;
}

.scrollbar-thin::-webkit-scrollbar-thumb {
  background: #7dd3fc;
  border-radius: 4px;
}

.scrollbar-thin::-webkit-scrollbar-thumb:hover {
  background: #38bdf8;
}

/* Fade-in animation for filtered results */
.fade-in {
  animation: fadeInUp 0.3s ease-in-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Line clamp for description truncation */
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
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

    <!-- Main Content -->
    <div class="flex-1 lg:ml-64 ml-0 w-full p-6">
        <!-- Mobile Hamburger Button (Visible only on small screens) -->
        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 
                    backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-cyan-600">Learning Materials</h2>
            <button onclick="showUploadForm()" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg shadow-md">
                + Post Learning Material
            </button>
        </div>

        <!-- Search and Filter Section -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search Bar -->
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Search materials by title or description..." 
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                
                <!-- Filter Dropdown -->
                <div class="md:w-48">
                    <select id="filterSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Materials</option>
                        <option value="file">Files</option>
                        <option value="youtube">YouTube Videos</option>
                        <option value="article">Articles</option>
                    </select>
                </div>
                
                <!-- Clear Filters Button -->
                <button id="clearFilters" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">
                    Clear
                </button>
            </div>
        </div>

        <!-- Cards grid with scrollable container -->
        <div class="max-h-[85vh] overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-blue-300 scrollbar-track-blue-100">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while ($row = $result->fetch_assoc()): 
                $file_path = $row['file_path'];
                $ext = strtolower(pathinfo(parse_url($file_path, PHP_URL_PATH), PATHINFO_EXTENSION));
            ?>
            <div class="material-card bg-white rounded-2xl shadow-lg hover:shadow-xl transition p-4 flex flex-col h-full relative" 
                 data-title="<?= htmlspecialchars(strtolower($row['title'])) ?>" 
                 data-description="<?= htmlspecialchars(strtolower($row['description'])) ?>" 
                 data-type="<?= htmlspecialchars($row['material_type']) ?>"
                 style="min-height: 400px;">

    <!-- Delete Button - Only show for materials uploaded by current user -->
    <?php if (isset($row['uploader_name']) && $row['uploader_name'] === $current_user_fullname): ?>
    <form method="POST" action="delete_material.php" 
          onsubmit="return confirmDelete(event, <?= $row['id'] ?>)" 
          class="absolute top-2 right-2">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <button type="submit" class="btn" title="Delete your material">
            <i class="fas fa-trash"></i>
        </button>
    </form>
    <?php endif; ?>

                <?php if ($row['material_type'] === 'file'): ?>
    <?php if (!empty($row['thumbnail'])): ?>
        <img src="<?= htmlspecialchars($row['thumbnail']) ?>" 
             class="w-full h-auto max-h-72 object-contain rounded-lg" 
             alt="Thumbnail">
        <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" 
           class="mt-2 inline-block text-cyan-600 hover:underline">Open File</a>
    <?php else: ?>
        <?php if (in_array($ext, ['mp4','webm','ogg'])): ?>
            <video controls class="w-full rounded-lg max-h-72">
                <source src="<?= htmlspecialchars($file_path) ?>" type="video/<?= htmlspecialchars($ext) ?>">
            </video>
        <?php elseif (in_array($ext, ['mp3'])): ?>
            <audio controls class="w-full">
                <source src="<?= htmlspecialchars($file_path) ?>" type="audio/mpeg">
            </audio>
        <?php elseif (in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
            <img src="<?= htmlspecialchars($file_path) ?>" 
                 class="w-full h-auto max-h-72 object-contain rounded-lg" 
                 alt="<?= htmlspecialchars($row['title']) ?>">
        <?php elseif (in_array($ext, ['pdf'])): ?>
            <iframe src="<?= htmlspecialchars($file_path) ?>" 
                    class="w-full h-72 rounded-lg" frameborder="0"></iframe>
            <a href="<?= htmlspecialchars($file_path) ?>" target="_blank" 
               class="mt-2 inline-block text-cyan-600 hover:underline">Open File</a>
        <?php else: ?>
            <a href="<?= htmlspecialchars($file_path) ?>" target="_blank" class="text-cyan-600 underline">Download File</a>
        <?php endif; ?>
    <?php endif; ?>

                <?php elseif ($row['material_type'] === 'youtube'): ?>
                    <iframe class="w-full h-56 rounded-lg" src="<?= htmlspecialchars($file_path) ?>" frameborder="0" allowfullscreen></iframe>

                <?php elseif ($row['material_type'] === 'article'): ?>
                    <?php if (!empty($row['thumbnail'])): ?>
                        <img src="<?= htmlspecialchars($row['thumbnail']) ?>" class="w-full h-56 object-cover rounded-lg" alt="Thumbnail">
                    <?php endif; ?>
                    <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="mt-2 inline-block text-cyan-600 hover:underline">View Article</a>
                <?php endif; ?>

                <h3 class="text-lg font-semibold mt-3 text-blue-800"><?= htmlspecialchars($row['title']) ?></h3>
                
                <!-- Source Information -->
                <?php if (isset($row['source']) && !empty($row['source'])): ?>
                    <div class="mt-2 p-2 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-600">
                            <strong>Source:</strong> <?= htmlspecialchars($row['source']) ?>
                        </p>
                    </div>
                <?php endif; ?>
                
                <!-- Uploader Information -->
                <div class="mt-2 text-xs text-gray-500 border-t pt-2">
                    <p>
                        <i class="fas fa-user text-gray-400"></i> 
                        <?= htmlspecialchars($row['uploader_name'] ?? 'Unknown Consultant') ?>
                        <span class="mx-2">•</span>
                        <i class="fas fa-clock text-gray-400"></i>
                        <?= isset($row['upload_date']) && $row['upload_date'] ? date('M j, Y g:i A', strtotime($row['upload_date'])) : 'Unknown Date' ?>
                    </p>
                </div>
                
                <div class="flex-grow flex flex-col justify-between">
                    <p class="text-gray-600 break-words whitespace-pre-wrap line-clamp-3" id="desc-<?= $row['id'] ?>"><?= htmlspecialchars($row['description']) ?></p>
                    <?php if (strlen($row['description']) > 150): ?>
                        <button onclick="showFullDescription(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['title'])) ?>', '<?= htmlspecialchars(addslashes($row['description'])) ?>')" 
                                class="mt-2 text-blue-600 hover:text-blue-800 text-sm font-medium self-start">
                            Read more...
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript to toggle the sidebar visibility -->
<script>
   // JavaScript to toggle the sidebar visibility
   const menuBtn = document.getElementById('menu-btn');
    const sidebar = document.getElementById('sidebar');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');

    // Open sidebar on hamburger click
    menuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

    // Close sidebar on close button click
    closeSidebarBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });
</script>

<script>
function showUploadForm() {
    Swal.fire({
        title: '📘 Post Learning Material',
        width: '640px',
        customClass: {
            popup: 'w-full max-w-[640px] md:max-w-[720px] overflow-x-hidden'
        },
        html: `
            <div class="text-left text-gray-700 text-sm max-w-full overflow-x-hidden">
              <div class="mx-auto w-full max-w-[520px] space-y-4">
                <!-- Copyright Warning -->
                <div class="bg-red-50 border-l-4 border-red-400 p-3 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">
                                <strong>⚠️ Copyright Notice:</strong> Only upload materials you own or have permission to share. 
                                Uploading copyrighted content without permission may result in legal action.
                            </p>
                        </div>
                    </div>
                </div>

                <label>Title <span class="text-red-500">*</span></label>
                <input id="swal-title" name="title" class="swal2-input w-full box-border" required>

                <label>Description <span class="text-red-500">*</span></label>
                <textarea id="swal-description" name="description" class="swal2-textarea w-full box-border resize-none h-40 overflow-y-auto" required></textarea>

                <!-- Source Attribution -->
                <label>Source/Creator <span class="text-red-500">*</span></label>
                <input id="swal-source" name="source" class="swal2-input w-full box-border" 
                       placeholder="e.g., Your name, Original author, Publisher" required>
                <p class="text-xs text-gray-500">Who created this material? (Required to prevent copyright issues)</p>

                <label>Material Type <span class="text-red-500">*</span></label>
                <select id="swal-material-type" name="material_type" class="swal2-select w-full box-border" onchange="toggleInputs()" required>
                    <option value="">-- Select Type --</option>
                    <option value="file">Upload File</option>
                    <option value="youtube">YouTube Link</option>
                    <option value="article">Article Link</option>
                </select>

                <div id="file_input" style="display:none">
                    <label>Upload File <span class="text-red-500">*</span></label>
                    <input type="file" name="upload_file" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png,.mp3,.mp4" class="swal2-file w-full box-border">
                    <p class="text-xs text-gray-500">Allowed: PDF, Word, PPT, JPG, PNG, MP3, MP4</p>

                    <label class="mt-2">Thumbnail (Optional)</label>
                    <input type="file" name="file_thumbnail" accept="image/*" class="swal2-file w-full box-border">
                </div>

                <div id="youtube_input" style="display:none">
                    <label>YouTube URL <span class="text-red-500">*</span></label>
                    <input type="url" name="youtube_link" class="swal2-input w-full box-border" placeholder="https://www.youtube.com/watch?v=...">
                </div>

                <div id="article_input" style="display:none">
                    <label>Article URL <span class="text-red-500">*</span></label>
                    <input type="url" name="article_link" class="swal2-input w-full box-border" placeholder="https://example.com/article">
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-info-circle"></i> 
                        Only educational, news, or government websites are allowed (.edu, .gov, .org preferred)
                    </p>
                    <label>Thumbnail (Optional)</label>
                    <input type="file" name="thumbnail" accept="image/*" class="swal2-file w-full box-border">
                </div>

                <!-- Copyright Compliance Agreement -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <input type="checkbox" id="swal-copyright-agreement" name="copyright_agreement" 
                                   class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" required>
                        </div>
                        <div class="ml-3">
                            <label for="swal-copyright-agreement" class="text-sm font-medium text-blue-900">
                                Copyright Compliance Agreement <span class="text-red-500">*</span>
                            </label>
                            <p class="text-xs text-blue-700 mt-1">
                                I confirm that I have the legal right to share this material and that I am not violating any copyright laws. 
                                I understand that I am responsible for any copyright violations.
                            </p>
                        </div>
                    </div>
                </div>
              </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Submit',
        preConfirm: () => {
            // Get form values
            const title = document.getElementById("swal-title").value.trim();
            const desc = document.getElementById("swal-description").value.trim();
            const source = document.getElementById("swal-source").value.trim();
            const type = document.getElementById("swal-material-type").value;
            const copyrightAgreement = document.getElementById("swal-copyright-agreement").checked;

            // Validation
            if (!title) {
                Swal.showValidationMessage('Title is required');
                return false;
            }

            if (!desc) {
                Swal.showValidationMessage('Description is required');
                return false;
            }

            if (!source) {
                Swal.showValidationMessage('Source/Creator is required');
                return false;
            }

            if (!copyrightAgreement) {
                Swal.showValidationMessage('You must agree to the copyright compliance terms');
                return false;
            }

            if (!type) {
                Swal.showValidationMessage('Material type is required');
                return false;
            }

            // Type-specific validation
            if (type === "file") {
                const fileInput = document.querySelector("input[name='upload_file']");
                if (!fileInput.files || fileInput.files.length === 0) {
                    Swal.showValidationMessage('Please select a file to upload');
                    return false;
                }
            } else if (type === "youtube") {
                const ytInput = document.querySelector("input[name='youtube_link']");
                const ytUrl = ytInput.value.trim();
                if (!ytUrl) {
                    Swal.showValidationMessage('YouTube URL is required');
                    return false;
                }
                // Basic URL validation
                if (!isValidUrl(ytUrl) || (!ytUrl.includes('youtube.com') && !ytUrl.includes('youtu.be'))) {
                    Swal.showValidationMessage('Please enter a valid YouTube URL');
                    return false;
                }
            } else if (type === "article") {
                const artInput = document.querySelector("input[name='article_link']");
                const artUrl = artInput.value.trim();
                if (!artUrl) {
                    Swal.showValidationMessage('Article URL is required');
                    return false;
                }
                // Basic URL validation
                if (!isValidUrl(artUrl)) {
                    Swal.showValidationMessage('Please enter a valid article URL');
                    return false;
                }
                // Validate article URL for legitimate educational content
                const validationResult = validateArticleUrl(artUrl);
                if (!validationResult.isValid) {
                    Swal.showValidationMessage(validationResult.message);
                    return false;
                }
            }

            // If validation passes, create and submit form
            const form = document.createElement("form");
            form.method = "POST";
            form.enctype = "multipart/form-data";

            form.innerHTML = `
                <input type="hidden" name="title" value="${title}">
                <input type="hidden" name="description" value="${desc}">
                <input type="hidden" name="source" value="${source}">
                <input type="hidden" name="material_type" value="${type}">
                <input type="hidden" name="copyright_agreement" value="1">
            `;

            if (type === "file") {
                const fileInput = document.querySelector("input[name='upload_file']");
                if (fileInput.files.length > 0) form.appendChild(fileInput.cloneNode(true));

                const thumb = document.querySelector("input[name='file_thumbnail']");
                if (thumb.files.length > 0) form.appendChild(thumb.cloneNode(true));
            } else if (type === "youtube") {
                const yt = document.querySelector("input[name='youtube_link']").value.trim();
                form.innerHTML += `<input type="hidden" name="youtube_link" value="${yt}">`;
            } else if (type === "article") {
                const art = document.querySelector("input[name='article_link']").value.trim();
                form.innerHTML += `<input type="hidden" name="article_link" value="${art}">`;
                const thumb = document.querySelector("input[name='thumbnail']");
                if (thumb.files.length > 0) form.appendChild(thumb.cloneNode(true));
            }
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function toggleInputs() {
    const type = document.getElementById("swal-material-type").value;
    document.getElementById("file_input").style.display = (type === "file") ? "block" : "none";
    document.getElementById("youtube_input").style.display = (type === "youtube") ? "block" : "none";
    document.getElementById("article_input").style.display = (type === "article") ? "block" : "none";
}

// Helper function to validate URLs
function isValidUrl(string) {
    try {
        new URL(string);
        return true;
    } catch (_) {
        return false;
    }
}

// Function to validate article URLs for legitimate educational content
function validateArticleUrl(url) {
    try {
        const urlObj = new URL(url);
        const hostname = urlObj.hostname.toLowerCase();
        const pathname = urlObj.pathname.toLowerCase();
        
        // Blocked domains (inappropriate content)
        const blockedDomains = [
            'pornhub.com', 'xvideos.com', 'xhamster.com', 'redtube.com', 'youporn.com',
            'facebook.com', 'instagram.com', 'twitter.com', 'tiktok.com', 'snapchat.com',
            'onlyfans.com', 'chaturbate.com', 'livejasmin.com', 'cam4.com',
            'adultfriendfinder.com', 'ashleymadison.com', 'badoo.com', 'tinder.com',
            'grindr.com', 'bumble.com', 'happn.com', 'okcupid.com',
            '4chan.org', '8kun.top', 'gab.com', 'parler.com',
            'bitcoin.org', 'cryptocurrency.com', 'gambling.com', 'casino.com',
            'bet365.com', 'pokerstars.com', '888.com', 'betfair.com'
        ];
        
        // Check for blocked domains
        for (const blockedDomain of blockedDomains) {
            if (hostname.includes(blockedDomain)) {
                return {
                    isValid: false,
                    message: 'This domain is not allowed. Please use legitimate educational or news websites.'
                };
            }
        }
        
        // Allowed educational domains (whitelist approach)
        const allowedDomains = [
            'wikipedia.org', 'en.wikipedia.org',
            'scholar.google.com', 'researchgate.net', 'academia.edu',
            'pubmed.ncbi.nlm.nih.gov', 'ncbi.nlm.nih.gov',
            'nature.com', 'science.org', 'cell.com', 'nejm.org',
            'mayoclinic.org', 'webmd.com', 'healthline.com', 'medlineplus.gov',
            'psychologytoday.com', 'apa.org', 'apa.org', 'apa.org',
            'coursera.org', 'edx.org', 'khanacademy.org', 'mit.edu',
            'harvard.edu', 'stanford.edu', 'yale.edu', 'princeton.edu',
            'berkeley.edu', 'caltech.edu', 'cmu.edu', 'mit.edu',
            'ted.com', 'tedx.com',
            'nytimes.com', 'washingtonpost.com', 'theguardian.com',
            'bbc.com', 'cnn.com', 'reuters.com', 'ap.org',
            'npr.org', 'pbs.org', 'propublica.org',
            'github.com', 'stackoverflow.com', 'stackexchange.com',
            'medium.com', 'dev.to', 'hackernoon.com',
            'gov', 'edu', 'org', 'mil'
        ];
        
        // Check for allowed domains or TLDs
        let isAllowed = false;
        for (const allowedDomain of allowedDomains) {
            if (hostname.includes(allowedDomain) || hostname.endsWith('.' + allowedDomain)) {
                isAllowed = true;
                break;
            }
        }
        
        // Check for .gov, .edu, .org, .mil TLDs
        const allowedTlds = ['.gov', '.edu', '.org', '.mil'];
        for (const tld of allowedTlds) {
            if (hostname.endsWith(tld)) {
                isAllowed = true;
                break;
            }
        }
        
        if (!isAllowed) {
            return {
                isValid: false,
                message: 'Please use legitimate educational, news, or government websites (.edu, .gov, .org domains preferred).'
            };
        }
        
        // Check for suspicious patterns in URL
        const suspiciousPatterns = [
            'adult', 'porn', 'sex', 'xxx', 'nude', 'naked',
            'gambling', 'casino', 'bet', 'poker', 'lottery',
            'crypto', 'bitcoin', 'trading', 'investment',
            'dating', 'hookup', 'escort', 'massage'
        ];
        
        const fullUrl = url.toLowerCase();
        for (const pattern of suspiciousPatterns) {
            if (fullUrl.includes(pattern)) {
                return {
                    isValid: false,
                    message: 'URL contains inappropriate content. Please use educational or professional websites.'
                };
            }
        }
        
        // Check if URL looks like a legitimate article (has meaningful path)
        if (pathname === '/' || pathname.length < 3) {
            return {
                isValid: false,
                message: 'Please provide a direct link to a specific article, not just the homepage.'
            };
        }
        
        return { isValid: true, message: 'Valid article URL' };
        
    } catch (error) {
        return {
            isValid: false,
            message: 'Invalid URL format. Please check the URL and try again.'
        };
    }
}

// Function to show full description in modal
function showFullDescription(id, title, description) {
    Swal.fire({
        title: title,
        html: `
            <div class="text-left max-w-2xl">
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <p class="text-gray-700 whitespace-pre-wrap leading-relaxed">${description}</p>
                </div>
            </div>
        `,
        width: '600px',
        showConfirmButton: true,
        confirmButtonText: 'Close',
        confirmButtonColor: '#3b82f6',
        customClass: {
            popup: 'text-left'
        }
    });
}
</script>

<?php if (isset($_GET['status']) && $_GET['status']==="success"): ?>
<script>Swal.fire("Success!", "Learning material posted!", "success");</script>
<?php elseif (isset($_GET['status']) && $_GET['status']==="error"): ?>
<script>Swal.fire("Error!", "Database error occurred.", "error");</script>
<?php elseif (isset($_GET['status']) && $_GET['status']==="deleted"): ?>
<script>Swal.fire("Deleted!", "Learning material removed.", "success");</script>
<?php elseif (isset($_GET['status']) && $_GET['status']==="delete_error"): ?>
<script>Swal.fire("Error!", "<?= isset($_GET['message']) ? htmlspecialchars($_GET['message']) : 'Failed to delete material.' ?>", "error");</script>
<?php endif; ?>

<script>
function confirmDelete(event, id) {
    event.preventDefault();
    Swal.fire({
        title: "Are you sure?",
        text: "This learning material will be permanently deleted.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#ea5455",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.submit(); // Submit the form
        }
    });
    return false;
}
</script>


<!--user profile floating icon on the top right corner--->
<?php include 'userfloatingicon.php'; ?>

<?php include 'footer.php'; ?>

<!-- Search and Filter JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterSelect = document.getElementById('filterSelect');
    const clearFilters = document.getElementById('clearFilters');
    const materialCards = document.querySelectorAll('.material-card');

    function filterMaterials() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const filterType = filterSelect.value;

        materialCards.forEach(card => {
            const title = card.getAttribute('data-title');
            const description = card.getAttribute('data-description');
            const type = card.getAttribute('data-type');

            const matchesSearch = searchTerm === '' || 
                title.includes(searchTerm) || 
                description.includes(searchTerm);
            
            const matchesFilter = filterType === '' || type === filterType;

            if (matchesSearch && matchesFilter) {
                card.style.display = 'flex';
                card.classList.add('fade-in');
            } else {
                card.style.display = 'none';
                card.classList.remove('fade-in');
            }
        });

        // Show "No results" message if no cards are visible
        const visibleCards = Array.from(materialCards).filter(card => card.style.display !== 'none');
        showNoResultsMessage(visibleCards.length === 0);

        // Scroll to top of materials container when filtering
        const materialsContainer = document.querySelector('.max-h-\\[70vh\\]');
        if (materialsContainer) {
            materialsContainer.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    function showNoResultsMessage(show) {
        let noResultsDiv = document.getElementById('noResultsMessage');
        
        if (show && !noResultsDiv) {
            noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'noResultsMessage';
            noResultsDiv.className = 'col-span-full text-center py-12';
            noResultsDiv.innerHTML = `
                <div class="text-gray-500">
                    <i class="fas fa-search text-4xl mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">No materials found</h3>
                    <p>Try adjusting your search terms or filters</p>
                </div>
            `;
            document.querySelector('.grid').appendChild(noResultsDiv);
        } else if (!show && noResultsDiv) {
            noResultsDiv.remove();
        }
    }

    function clearAllFilters() {
        searchInput.value = '';
        filterSelect.value = '';
        filterMaterials();
    }

    // Event listeners
    searchInput.addEventListener('input', filterMaterials);
    filterSelect.addEventListener('change', filterMaterials);
    clearFilters.addEventListener('click', clearAllFilters);

    // Initial filter
    filterMaterials();
});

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

<!-- External Scripts -->
<script src="scripts.js" defer></script>

</body>
</html>
