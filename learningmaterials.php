<?php
session_start();
require_once __DIR__ . '/config.php';

// Set timezone to Philippines
date_default_timezone_set('Asia/Manila');

// Restrict to logged-in students
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'student') {
    header("Location: landing.php");
    exit();
}

// DB connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// Fetch materials
$result = $conn->query("SELECT * FROM learning_materials ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>Learning Materials – TheraCare</title>

    <!-- CDN Links (CSS) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <!-- External CSS -->
    <link href="styles.css" rel="stylesheet"/>
    <style>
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

    /* Line clamp for description truncation */
    .line-clamp-3 {
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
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

    <!-- Main Content -->
    <div class="flex-1 lg:ml-64 ml-0 w-full p-6">
        <!-- Mobile Hamburger Button (Visible only on small screens) -->
        <button id="menu-btn" class="lg:hidden fixed top-14 left-0 transform -translate-y-1/2 bg-blue-900/30 
                    backdrop-blur-md text-white w-6 h-24 rounded-r-2xl shadow-md z-40 focus:outline-none">
            <i class="fas fa-arrow-right"></i>
        </button>

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-cyan-600">Learning Materials</h2>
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
            <div class="material-card bg-white rounded-2xl shadow-lg hover:shadow-xl transition p-4 flex flex-col h-full" 
                 data-title="<?= htmlspecialchars(strtolower($row['title'])) ?>" 
                 data-description="<?= htmlspecialchars(strtolower($row['description'])) ?>" 
                 data-type="<?= htmlspecialchars($row['material_type']) ?>"
                 style="min-height: 400px;">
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
                        <img src="<?= htmlspecialchars($row['thumbnail']) ?>" 
                             class="w-full h-auto max-h-72 object-contain rounded-lg" alt="Thumbnail">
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

<!-- External Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="scripts.js" defer></script>

</body>
</html>
