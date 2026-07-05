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
    <link rel="stylesheet" href="journal.css" />
    <link href="styles.css" rel="stylesheet"/>
    <link href="theracare_journal.css" rel="stylesheet"/>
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
<div class="flex-1 lg:ml-64 ml-0 w-full pb-40">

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
            <div class="journal-box max-w-4xl mx-auto p-4">
                <h1 class="text-3xl font-bold text-blue-900">Journal</h1>
                <p>A safe space to write, reflect, and keep track of your daily thoughts, feelings, and experiences.</p>
            </div>
   

      <div class="w-full flex justify-center mb-4">
  <div class="flex items-center space-x-4 flex-wrap justify-center">
    <!-- Add Journal Button -->
    <button class="add-journal-btn" onclick="openModal()">
      <i class="fas fa-file-alt"></i> Add Journal
    </button>

    <!-- Date Filter Dropdown -->
    <div class="relative">
      <select id="date-filter" class="p-2 border border-blue-900 rounded bg-white text-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="filterByDate()">
        <option value="all">All Time</option>
        <option value="today">Today</option>
        <option value="week">Last 7 Days</option>
        <option value="month">Last 30 Days</option>
      </select>
    </div>

    <!-- Search Bar -->
    <input id="search-input" type="text" placeholder="Search Journal..." class="p-2 border border-blue-900 rounded w-64" oninput="searchJournal()">
  </div>
</div>
      

<div id="entries-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 px-4 max-w-7xl mx-auto mt-4 max-h-[600px] overflow-y-auto">
      <div id="journalModal" class="modal">
    <div class="modal-content">
      <h2><i class="fas fa-pen-nib"></i> New Journal Entry</h2>

      <label for="journal-title" class="modal-label"><i class="fas fa-pencil-alt"></i> Title</label>
      <input type="text" id="journal-title" class="modal-input" placeholder="Enter your journal title" />

      <input type="hidden" id="journal-id" />

      <label for="journal-body" class="modal-label"><i class="fas fa-feather-alt"></i> What's on your mind?</label>
      <textarea id="journal-body" class="modal-textarea" placeholder="Start writing..."></textarea>

      <div class="modal-buttons">
        <button class="btn-save" onclick="saveJournal()">Save</button>
        <button class="btn-cancel" onclick="closeModal()">Cancel</button>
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

    // Global variables to store journal data
    let allJournalEntries = [];
    let filteredEntries = [];

    // Function to format date for display
    function formatDate(dateString) {
        // Create date object from the string - this handles timezone automatically
        const date = new Date(dateString);
        
        // Get current date for comparison
        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        const entryDate = new Date(date.getFullYear(), date.getMonth(), date.getDate());
        
        // Format time in user's local timezone
        const timeString = date.toLocaleTimeString('en-US', { 
            hour: 'numeric', 
            minute: '2-digit',
            hour12: true 
        });
        
        // Check if it's today
        if (entryDate.getTime() === today.getTime()) {
            return `Today at ${timeString}`;
        }
        
        // Check if it's yesterday
        const yesterday = new Date(today);
        yesterday.setDate(yesterday.getDate() - 1);
        if (entryDate.getTime() === yesterday.getTime()) {
            return `Yesterday at ${timeString}`;
        }
        
        // For other dates, show the full date in user's local timezone
        const dateOptions = {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        };
        
        // Combine formatted date and time
        const fullDate = date.toLocaleDateString('en-US', { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric'
        });
        
        return `${fullDate} at ${timeString}`;
    }

    // Function to search through journal entries
    function searchJournal() {
        const searchTerm = document.getElementById('search-input').value.toLowerCase();
        const entries = document.querySelectorAll('.journal-entry');

        entries.forEach(entry => {
            const title = entry.querySelector('h3').textContent.toLowerCase();
            const body = entry.querySelector('p').textContent.toLowerCase();

            if (title.includes(searchTerm) || body.includes(searchTerm)) {
                entry.style.display = 'block';  // Show matching entry
            } else {
                entry.style.display = 'none';   // Hide non-matching entry
            }
        });
    }

    // Function to filter entries by date
    function filterByDate() {
        const filterValue = document.getElementById('date-filter').value;
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        filteredEntries = allJournalEntries.filter(entry => {
            const entryDate = new Date(entry.created_at);
            entryDate.setHours(0, 0, 0, 0);

            switch (filterValue) {
                case 'today':
                    return entryDate.getTime() === today.getTime();
                case 'week':
                    const weekAgo = new Date(today);
                    weekAgo.setDate(today.getDate() - 7);
                    return entryDate >= weekAgo;
                case 'month':
                    const monthAgo = new Date(today);
                    monthAgo.setDate(today.getDate() - 30);
                    return entryDate >= monthAgo;
                case 'all':
                default:
                    return true;
            }
        });

        // Clear current entries and rebuild with filtered data
        clearEntriesContainer();
        displayJournalEntries(filteredEntries);
    }

    // Function to clear the entries container
    function clearEntriesContainer() {
        const container = document.getElementById('entries-container');
        // Remove all journal entries but keep the modal
        const entries = container.querySelectorAll('.journal-entry, .month-separator');
        entries.forEach(entry => entry.remove());
    }

    // Function to display journal entries with month separators
    function displayJournalEntries(entries) {
        const container = document.getElementById('entries-container');
        let currentMonth = '';

        entries.forEach(entry => {
            const entryDate = new Date(entry.created_at);
            const entryMonth = entryDate.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'long' 
            });

            // Add month separator if this is a new month
            if (entryMonth !== currentMonth) {
                const monthSeparator = document.createElement('div');
                monthSeparator.className = 'month-separator col-span-full flex items-center my-4';
                monthSeparator.innerHTML = `
                    <div class="flex-grow border-t border-gray-300"></div>
                    <div class="px-4 py-2 bg-blue-100 text-blue-900 font-semibold rounded-lg shadow-sm">
                        <i class="fas fa-calendar-alt mr-2"></i>${entryMonth}
                    </div>
                    <div class="flex-grow border-t border-gray-300"></div>
                `;
                container.appendChild(monthSeparator);
                currentMonth = entryMonth;
            }

            // Add the journal entry
            prependJournal(entry);
        });
    }

    function openModal() {
    document.getElementById('journalModal').style.display = 'flex';
  }

  function closeModal() {
    document.getElementById('journalModal').style.display = 'none';
    document.getElementById('journal-title').value = '';
    document.getElementById('journal-body').value = '';
    document.getElementById('journal-id').value = '';
  }

  function saveJournal() {
    const id = document.getElementById('journal-id').value;
    const title = document.getElementById('journal-title').value.trim();
    const body = document.getElementById('journal-body').value.trim();
    
    console.log('Save button clicked, ID:', id, 'Title:', title, 'Body length:', body.length);

    if (title === '' || body === '') {
      alert('Please fill out both the title and body.');
      return;
    }

    const xhr = new XMLHttpRequest();
    const url = id ? "edit_journal.php" : "save_journal.php";
    const params = `title=${encodeURIComponent(title)}&body=${encodeURIComponent(body)}${id ? `&id=${id}` : ''}`;
    
    console.log('Sending request to:', url, 'with params:', params);

    xhr.open("POST", url, true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
      console.log('Response status:', xhr.status, 'Response text:', xhr.responseText);
      if (xhr.status === 200) {
        closeModal();
        // Refresh the journal entries instead of reloading the page
        fetch("get_journals.php")
          .then(response => response.json())
          .then(data => {
            allJournalEntries = data;
            filteredEntries = data;
            allJournalEntries.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
            clearEntriesContainer();
            displayJournalEntries(allJournalEntries);
          });
      } else {
        alert('Error saving journal. Please try again.');
      }
    };
    xhr.onerror = function() {
      console.log('Request failed');
      alert('Network error. Please check your connection.');
    };
    xhr.send(params);
  }

  function prependJournal(entry) {
  const container = document.getElementById('entries-container');

  const entryDiv = document.createElement('div');
  entryDiv.setAttribute('data-id', entry.id);
  entryDiv.className = `
    journal-entry
    w-full max-w-md h-[200px]
    bg-white p-4 mb-4 rounded-lg shadow-md
    cursor-pointer flex flex-col justify-between
  `;

  // Handle click to open full view
  entryDiv.addEventListener('click', (e) => {
    if (e.target.tagName !== 'BUTTON') {
      Swal.fire({
        title: entry.title,
        html: `
          <p style="white-space: pre-wrap; text-align: left;">${entry.body}</p>
          <small class="block mt-4 text-gray-500">Written on ${formatDate(entry.created_at)}</small>
        `,
        confirmButtonText: 'Close',
        width: '600px',
        scrollbarPadding: false,
      });
    }
  });

  // Title
  const title = document.createElement('h3');
  title.className = 'text-lg font-semibold text-gray-800 mb-1 truncate';
  title.textContent = entry.title;

  // Body with ellipsis
  const body = document.createElement('p');
  body.className = `
    text-sm text-gray-700
    overflow-hidden text-ellipsis
    whitespace-nowrap
  `;
  body.textContent = entry.body;

  // Date
  const date = document.createElement('small');
  date.className = 'text-xs text-gray-500 mt-1';
  const formattedDate = formatDate(entry.created_at);
  date.textContent = `Written on ${formattedDate}`;

  // Actions (Edit/Delete)
  const actions = document.createElement('div');
  actions.className = 'mt-3 flex space-x-2';

  const editBtn = document.createElement('button');
  editBtn.className = 'px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm';
  editBtn.textContent = 'Edit';
  editBtn.onclick = (e) => {
    e.stopPropagation();
    editJournal(entry.id, entry.title, entry.body);
  };

  const deleteBtn = document.createElement('button');
  deleteBtn.className = 'px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm';
  deleteBtn.textContent = 'Delete';
  deleteBtn.onclick = (e) => {
    e.stopPropagation();
    deleteJournal(entry.id);
  };

  actions.appendChild(editBtn);
  actions.appendChild(deleteBtn);

  // Append all
  entryDiv.appendChild(title);
  entryDiv.appendChild(body);
  entryDiv.appendChild(date);
  entryDiv.appendChild(actions);

  container.appendChild(entryDiv);
}


  function escapeQuotes(text) {
    return text.replace(/'/g, "\\'").replace(/"/g, '&quot;');
  }

  function editJournal(id, title, body) {
    document.getElementById('journal-id').value = id;
    document.getElementById('journal-title').value = title;
    document.getElementById('journal-body').value = body;
    openModal();
  }

  function deleteJournal(id) {
  Swal.fire({
    title: 'Are you sure?',
    text: "This journal entry will be permanently deleted.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      const xhr = new XMLHttpRequest();
      xhr.open("POST", "delete_journal.php", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
      xhr.onload = function () {
        if (xhr.status === 200) {
          document.querySelector(`[data-id="${id}"]`).remove();
          Swal.fire({
            title: 'Deleted!',
            text: 'Your journal entry has been deleted.',
            icon: 'success',
            confirmButtonColor: '#3085d6'
          });
        }
      };
      xhr.send(`id=${id}`);
    }
  });
}

  window.onload = function () {
  fetch("get_journals.php")
    .then(response => response.json())
    .then(data => {
      // Store all entries globally
      allJournalEntries = data;
      filteredEntries = data;
      
      // Sort from newest to oldest based on 'created_at'
      allJournalEntries.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
      
      // Display entries with month separators
      displayJournalEntries(allJournalEntries);
    });
};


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
