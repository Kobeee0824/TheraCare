<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/config.php';

// Database connection
$servername = DB_HOST;
$username = DB_USERNAME;
$password = DB_PASSWORD;
$dbname = DB_NAME;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure only consultants can access this page based on username
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: landing.php');
    exit();
}

// Get the logged-in user's username
$loggedInUsername = $_SESSION['username'];

// Check if the user is a consultant
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $loggedInUsername);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // User is not a consultant
    header('Location: landing.php');
    exit();
}

// Get filters from GET parameters
$searchQuery = isset($_GET['search']) ? $_GET['search'] : '';
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';
$reasonFilter = isset($_GET['reason']) ? $_GET['reason'] : '';
$sortBy = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'dateCreated_desc';
$itemsPerPage = 25; // Fixed to 25 items per page
$pageNumber = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($pageNumber - 1) * $itemsPerPage;

// Prepare SQL with filters and search
// Use prepared statements to avoid SQL injection
$sqlBase = "FROM appointments_tbl WHERE 1=1 ";
$params = [];
$types = "";

// Add search filters
if ($searchQuery !== '') {
    $sqlBase .= "AND (id LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR datepicked LIKE ? OR reason LIKE ?) ";
    $searchParam = "%" . $searchQuery . "%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam, $searchParam]);
    $types .= "sssss";
}

// Add status filter if set
if ($statusFilter !== '') {
    $sqlBase .= "AND status = ? ";
    $params[] = $statusFilter;
    $types .= "s";
}

// Add reason filter if set
if ($reasonFilter !== '') {
    if ($reasonFilter === 'other') {
        // For "other", show reasons that don't match the predefined categories
        $sqlBase .= "AND reason NOT LIKE ? AND reason NOT LIKE ? AND reason NOT LIKE ? AND reason NOT LIKE ? AND reason NOT LIKE ? AND reason NOT LIKE ? AND reason NOT LIKE ? AND reason NOT LIKE ? AND reason NOT LIKE ? ";
        $params = array_merge($params, [
            "%anxiety%", "%depression%", "%stress%", "%academic%", 
            "%personal%", "%family%", "%relationship%", "%career%", "%other%"
        ]);
        $types .= "sssssssss";
    } else {
        $sqlBase .= "AND reason LIKE ? ";
        $params[] = "%" . $reasonFilter . "%";
        $types .= "s";
    }
}


// Get total count for pagination
$countSql = "SELECT COUNT(*) as total " . $sqlBase;
$countStmt = $conn->prepare($countSql);
if ($types) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalRecords = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $itemsPerPage);

// Validate sort_by to prevent SQL injection
$allowedSortOptions = ['dateCreated_desc', 'dateCreated_asc', 'datepicked_desc', 'datepicked_asc', 'timeslot_desc', 'timeslot_asc'];

if (!in_array($sortBy, $allowedSortOptions)) {
    $sortBy = 'dateCreated_desc';
}

// Parse sort field and order
list($sortField, $sortOrder) = explode('_', $sortBy);

// Get actual data
$dataSql = "SELECT * " . $sqlBase . " ORDER BY " . $sortField . " " . strtoupper($sortOrder) . " LIMIT ? OFFSET ?";
$dataStmt = $conn->prepare($dataSql);

if ($types) {
    // Bind the search and status params + 2 integers for limit and offset
    $typesWithLimit = $types . "ii";
    $paramsWithLimit = array_merge($params, [$itemsPerPage, $offset]);
    $dataStmt->bind_param($typesWithLimit, ...$paramsWithLimit);
} else {
    // No search or status filter, just bind limit and offset
    $dataStmt->bind_param("ii", $itemsPerPage, $offset);
}

$dataStmt->execute();
$result = $dataStmt->get_result();

$requests = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $requests[] = $row;
    }
} else {
    $requests = null;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Central Request Table</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.lordicon.com/lordicon.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
</head>
<body class="bg-blue-50 text-gray-800 font-sans">

  <div class="max-w-7xl mx-auto py-10 px-4">
    <a href="consultant.php" class="inline-block mb-4">
      <lord-icon
        src="https://cdn.lordicon.com/dcyiaoek.json"
        trigger="hover"
        colors="primary:#104891"
        style="width:60px;height:60px">
      </lord-icon>
    </a>

    <h1 class="text-3xl font-bold text-center mb-8 text-blue-800">Central Request Table</h1>

    <!-- Advanced Filter Form -->
    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
      <h3 class="text-lg font-semibold mb-4 text-blue-800 flex items-center">
        <i class="fas fa-filter text-blue-600 mr-2"></i>
        Advanced Filters & Sorting
      </h3>
      
      <form method="get" class="space-y-4">
        <!-- First Row: Search and Basic Filters -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
            <input
              type="text"
              name="search"
              placeholder="Search name, reason, date..."
              value="<?php echo htmlspecialchars($searchQuery); ?>"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-blue-50"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select
              name="status"
              class="w-full px-3 py-2 border border-gray-300 rounded-md bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="" <?php if ($statusFilter === '') echo 'selected'; ?>>All Statuses</option>
              <option value="pending" <?php if ($statusFilter === 'pending') echo 'selected'; ?>>Pending</option>
              <option value="accepted" <?php if ($statusFilter === 'accepted') echo 'selected'; ?>>Accepted</option>
              <option value="rejected" <?php if ($statusFilter === 'rejected') echo 'selected'; ?>>Rejected</option>
              <option value="cancelled" <?php if ($statusFilter === 'cancelled') echo 'selected'; ?>>Cancelled</option>
              <option value="completed" <?php if ($statusFilter === 'completed') echo 'selected'; ?>>Completed</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Student's Reason</label>
            <select
              name="reason"
              class="w-full px-3 py-2 border border-gray-300 rounded-md bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="" <?php if ($reasonFilter === '') echo 'selected'; ?>>All Reasons</option>
              <option value="anxiety" <?php if ($reasonFilter === 'anxiety') echo 'selected'; ?>>Anxiety</option>
              <option value="depression" <?php if ($reasonFilter === 'depression') echo 'selected'; ?>>Depression</option>
              <option value="stress" <?php if ($reasonFilter === 'stress') echo 'selected'; ?>>Stress</option>
              <option value="academic" <?php if ($reasonFilter === 'academic') echo 'selected'; ?>>Academic Issues</option>
              <option value="personal" <?php if ($reasonFilter === 'personal') echo 'selected'; ?>>Personal Issues</option>
              <option value="family" <?php if ($reasonFilter === 'family') echo 'selected'; ?>>Family Issues</option>
              <option value="relationship" <?php if ($reasonFilter === 'relationship') echo 'selected'; ?>>Relationship Issues</option>
              <option value="career" <?php if ($reasonFilter === 'career') echo 'selected'; ?>>Career Guidance</option>
              <option value="other" <?php if ($reasonFilter === 'other') echo 'selected'; ?>>Other</option>
            </select>
          </div>

        </div>

        <!-- Second Row: Sorting and Action Buttons -->
        <div class="flex flex-col md:flex-row gap-4 items-end">
          <div class="flex-1 md:max-w-md">
            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
            <select
              name="sort_by"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
            >
              <option value="dateCreated_desc" <?php if ($sortBy === 'dateCreated_desc') echo 'selected'; ?>>Date and Time Requested (newest first)</option>
              <option value="dateCreated_asc" <?php if ($sortBy === 'dateCreated_asc') echo 'selected'; ?>>Date and Time Requested (oldest first)</option>
              <option value="datepicked_desc" <?php if ($sortBy === 'datepicked_desc') echo 'selected'; ?>>Appointment Date (newest first)</option>
              <option value="datepicked_asc" <?php if ($sortBy === 'datepicked_asc') echo 'selected'; ?>>Appointment Date (oldest first)</option>
              <option value="timeslot_desc" <?php if ($sortBy === 'timeslot_desc') echo 'selected'; ?>>Timeslot (newest first)</option>
              <option value="timeslot_asc" <?php if ($sortBy === 'timeslot_asc') echo 'selected'; ?>>Timeslot (oldest first)</option>
            </select>
          </div>

          <div class="flex gap-2 md:flex-shrink-0">
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm flex items-center justify-center whitespace-nowrap">
              <i class="fas fa-search mr-2"></i>Apply Filters
            </button>
            <a href="?" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors font-medium text-sm flex items-center justify-center whitespace-nowrap">
              <i class="fas fa-times mr-2"></i>Clear
            </a>
          </div>
        </div>
      </form>
    </div>


    <!-- Results Summary -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
          <h2 class="text-lg font-semibold text-blue-800">Appointment Requests</h2>
          <span class="text-sm text-blue-600 bg-blue-100 px-3 py-1 rounded-full">
            <?php echo $totalRecords; ?> total request<?php echo $totalRecords !== 1 ? 's' : ''; ?>
          </span>
          <?php if ($totalPages > 1): ?>
            <span class="text-sm text-blue-600 bg-blue-100 px-3 py-1 rounded-full">
              Page <?php echo $pageNumber; ?> of <?php echo $totalPages; ?>
            </span>
          <?php endif; ?>
        </div>
        
        <!-- Active Filters Display -->
        <div class="flex flex-wrap gap-2">
          <?php if ($searchQuery !== ''): ?>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
              <i class="fas fa-search mr-1"></i>Search: "<?php echo htmlspecialchars($searchQuery); ?>"
            </span>
          <?php endif; ?>
          
          <?php if ($statusFilter !== ''): ?>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
              <i class="fas fa-flag mr-1"></i>Status: <?php echo ucfirst($statusFilter); ?>
            </span>
          <?php endif; ?>
          
          <?php if ($reasonFilter !== ''): ?>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
              <i class="fas fa-comment mr-1"></i>Reason: <?php echo ucfirst($reasonFilter); ?>
            </span>
          <?php endif; ?>
          
          
          <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
            <i class="fas fa-sort mr-1"></i>Sort: <?php 
              $sortDisplay = str_replace('_', ' ', $sortBy);
              $sortDisplay = str_replace('desc', '(newest first)', $sortDisplay);
              $sortDisplay = str_replace('asc', '(oldest first)', $sortDisplay);
              echo ucfirst($sortDisplay);
            ?>
          </span>
        </div>
      </div>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6 overflow-x-auto">

      <table class="min-w-full border border-gray-300 text-sm">
        <thead>
          <tr class="bg-blue-100 text-blue-800">
            <th class="p-3 text-left">Date & Time Requested</th>
            <th class="p-3 text-left">Student Name</th>
            <th class="p-3 text-left">Appointment Date</th>
            <th class="p-3 text-left">Timeslot</th>
            <th class="p-3 text-left">Student's Reason</th>
            <th class="p-3 text-left">Diagnosis Notes</th>
            <th class="p-3 text-left">Handled By</th>
            <th class="p-3 text-left">Actions</th>
            <th class="p-3 text-left">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php if ($requests): ?>
            <?php foreach ($requests as $request): ?>
              <tr class="hover:bg-blue-50">
<?php
  // Precompute status for this row to avoid undefined variable order issues
  $status = strtolower($request['status']);
  $statusClass = match ($status) {
    'pending' => 'text-yellow-500',
    'accepted' => 'text-green-600',
    'rejected' => 'text-red-600',
    'cancelled' => 'text-gray-500',
    'completed' => 'text-blue-600',
    default => ''
  };
  $recommendFollowup = !empty($request['recommend_followup']);
  $hasCounselingNotes = isset($request['counseling_notes']) && trim((string)$request['counseling_notes']) !== '';
  $acceptedBy = $request['accepted_by'] ?? '';
  $isAssignedConsultant = $acceptedBy === ($_SESSION['username'] ?? '');
  $counselingStudentNameJson = htmlspecialchars(json_encode(trim(($request['first_name'] ?? '') . ' ' . ($request['last_name'] ?? ''))), ENT_QUOTES, 'UTF-8');
  $counselingConsultantJson = htmlspecialchars(json_encode($_SESSION['username'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
                <td class="p-3"><?php echo htmlspecialchars($request['dateCreated']); ?></td>
                <td class="p-3">
                  <button
                    class="text-blue-700 hover:underline student-profile-btn"
                    data-username="<?php echo htmlspecialchars($request['username'] ?? ''); ?>"
                    data-fullname="<?php echo htmlspecialchars($request['first_name'] . ' ' . $request['last_name']); ?>"
                    data-id="<?php echo htmlspecialchars($request['id']); ?>"
                  >
                    <?php echo htmlspecialchars($request['first_name'] . ' ' . $request['last_name']); ?>
                  </button>
                </td>
                <td class="p-3"><?php echo htmlspecialchars($request['datepicked']); ?></td>
                <td class="p-3"><?php echo htmlspecialchars($request['timeslot']); ?></td>
                <td class="p-3"><?php echo htmlspecialchars($request['reason']); ?></td>
                <td class="p-3">
  <?php 
  $canView = in_array(strtolower($request['status']), ['accepted', 'completed']);
  $canEdit = $canView && ($request['accepted_by'] === $_SESSION['username'] || 
                         (empty($request['diagnosis_notes']) && $request['accepted_by'] === $_SESSION['username']));
  $hasNotes = !empty($request['diagnosis_notes']);
  ?>
  
  <?php if ($canView): ?>
    <?php if ($hasNotes): ?>
      <!-- View button for all consultants -->
      <button
        onclick="showNotesModal(<?php echo $request['id']; ?>, '<?php echo htmlspecialchars(addslashes($request['diagnosis_notes'])); ?>', <?php echo $canEdit ? 'true' : 'false'; ?>, <?php echo $recommendFollowup ? 'true' : 'false'; ?>)"
        class="inline-block px-3 py-2 text-white text-xs rounded-md bg-green-500 hover:bg-green-600 mr-1"
        title="Written by: <?php echo htmlspecialchars($request['diagnosis_by'] ?? 'Unknown'); ?>">
        View Diagnosis
      </button>
      
    <?php else: ?>
      <!-- Add Notes button only for the consultant who accepted the request -->
      <?php if ($canEdit): ?>
        <button
          onclick="showNotesModal(<?php echo $request['id']; ?>, '', true, <?php echo $recommendFollowup ? 'true' : 'false'; ?>)"
          class="inline-block px-4 py-2 text-white text-xs rounded-md bg-blue-500 hover:bg-blue-600 mb-1">
          Add Notes
        </button>
        <?php if ($status !== 'completed' && $status !== 'cancelled'): ?>
          <br>
          <button
            onclick="confirmCancellation(<?php echo $request['id']; ?>)"
            class="inline-block px-4 py-2 text-white text-xs rounded-md bg-orange-500 hover:bg-orange-600">
            Cancel
          </button>
        <?php endif; ?>
      <?php else: ?>
        <span class="text-gray-500 text-xs">No notes yet</span>
      <?php endif; ?>
    <?php endif; ?>

    <?php if ($isAssignedConsultant || $hasCounselingNotes): ?>
      <div class="mt-2">
        <button
          onclick="showCounselingNotesModal(<?php echo (int)$request['id']; ?>, <?php echo $hasCounselingNotes ? 'true' : 'false'; ?>, <?php echo $isAssignedConsultant ? 'true' : 'false'; ?>, <?php echo $counselingStudentNameJson; ?>, <?php echo htmlspecialchars(json_encode($acceptedBy ?? ''), ENT_QUOTES, 'UTF-8'); ?>)"
          class="inline-block px-4 py-2 text-white text-xs rounded-md <?php echo $hasCounselingNotes ? 'bg-purple-600 hover:bg-purple-700' : ($isAssignedConsultant ? 'bg-purple-500 hover:bg-purple-600' : 'bg-purple-400 cursor-not-allowed'); ?>"
          <?php echo $isAssignedConsultant || $hasCounselingNotes ? '' : 'disabled'; ?>>
          <?php
            if ($hasCounselingNotes) {
              echo 'View Counseling Notes';
            } else {
              echo $isAssignedConsultant ? 'Counseling Notes' : 'Counseling Notes (Unavailable)';
            }
          ?>
        </button>
      </div>
    <?php endif; ?>
  <?php else: ?>
    <span class="text-gray-400 text-xs">Not available</span>
  <?php endif; ?>
</td>

                <td class="p-3">
                  <?php echo !empty($request['accepted_by']) ? htmlspecialchars($request['accepted_by']) : '-'; ?>
                </td>
                <td class="p-3">
                  <?php $isPending = $status === 'pending'; ?>
                  <a href="<?php echo $isPending ? 'approve_request.php?id=' . $request['id'] : '#'; ?>"
                    class="inline-block px-4 py-2 text-white text-xs rounded-md mb-1 mr-2 
                    <?php echo $isPending ? 'bg-green-500 hover:bg-green-600' : 'bg-gray-400 cursor-not-allowed'; ?>">
                    Accept
                  </a>
                  <button
                    onclick="confirmRejection(<?php echo $request['id']; ?>)"
                    class="inline-block px-4 py-2 text-white text-xs rounded-md mb-1 
                    <?php echo $isPending ? 'bg-red-500 hover:bg-red-600' : 'bg-gray-400 cursor-not-allowed'; ?>"
                    <?php echo !$isPending ? 'disabled' : ''; ?>>
                    Decline
                  </button>
                </td>
                <td class="p-3">
                  <?php /* status precomputed above */ ?>
<span class="font-semibold <?php echo $statusClass; ?>">
  <?php echo ucfirst($status); ?>
</span>


                  <?php if ($status === 'rejected' && !empty($request['rejection_reason'])): ?>
                    <div class="text-xs text-red-700 mt-1">
                      Reason: <em><?php echo htmlspecialchars($request['rejection_reason']); ?></em>
                    </div>
                  <?php endif; ?>
                  
                  <?php if ($status === 'cancelled' && !empty($request['cancellation_reason'])): ?>
                    <div class="text-xs text-orange-700 mt-1">
                      Reason: <em><?php echo htmlspecialchars($request['cancellation_reason']); ?></em>
                    </div>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" class="p-4 text-center text-gray-600 italic">No appointments found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>

      <!-- Pagination Links -->
      <?php if ($totalPages > 1): ?>
        <div class="mt-6 flex flex-wrap justify-center items-center space-x-2 space-y-2">
          <!-- Previous Button -->
          <?php if ($pageNumber > 1): ?>
            <a href="?page=<?php echo $pageNumber - 1; ?>&search=<?php echo urlencode($searchQuery); ?>&status=<?php echo urlencode($statusFilter); ?>&reason=<?php echo urlencode($reasonFilter); ?>&sort_by=<?php echo urlencode($sortBy); ?>"
              class="px-3 py-2 rounded-md bg-blue-200 text-blue-800 hover:bg-blue-300 transition-colors">
              <i class="fas fa-chevron-left mr-1"></i>Previous
            </a>
          <?php endif; ?>

          <!-- Page Numbers -->
          <?php
          $startPage = max(1, $pageNumber - 2);
          $endPage = min($totalPages, $pageNumber + 2);
          
          if ($startPage > 1): ?>
            <a href="?page=1&search=<?php echo urlencode($searchQuery); ?>&status=<?php echo urlencode($statusFilter); ?>&reason=<?php echo urlencode($reasonFilter); ?>&sort_by=<?php echo urlencode($sortBy); ?>"
              class="px-3 py-2 rounded-md bg-blue-200 text-blue-800 hover:bg-blue-300 transition-colors">
              1
            </a>
            <?php if ($startPage > 2): ?>
              <span class="px-2 py-2 text-gray-500">...</span>
            <?php endif; ?>
          <?php endif; ?>

          <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($searchQuery); ?>&status=<?php echo urlencode($statusFilter); ?>&reason=<?php echo urlencode($reasonFilter); ?>&sort_by=<?php echo urlencode($sortBy); ?>"
              class="px-3 py-2 rounded-md <?php echo ($i === $pageNumber) ? 'bg-blue-600 text-white' : 'bg-blue-200 text-blue-800 hover:bg-blue-300'; ?> transition-colors">
              <?php echo $i; ?>
            </a>
          <?php endfor; ?>

          <?php if ($endPage < $totalPages): ?>
            <?php if ($endPage < $totalPages - 1): ?>
              <span class="px-2 py-2 text-gray-500">...</span>
            <?php endif; ?>
            <a href="?page=<?php echo $totalPages; ?>&search=<?php echo urlencode($searchQuery); ?>&status=<?php echo urlencode($statusFilter); ?>&reason=<?php echo urlencode($reasonFilter); ?>&sort_by=<?php echo urlencode($sortBy); ?>"
              class="px-3 py-2 rounded-md bg-blue-200 text-blue-800 hover:bg-blue-300 transition-colors">
              <?php echo $totalPages; ?>
            </a>
          <?php endif; ?>

          <!-- Next Button -->
          <?php if ($pageNumber < $totalPages): ?>
            <a href="?page=<?php echo $pageNumber + 1; ?>&search=<?php echo urlencode($searchQuery); ?>&status=<?php echo urlencode($statusFilter); ?>&reason=<?php echo urlencode($reasonFilter); ?>&sort_by=<?php echo urlencode($sortBy); ?>"
              class="px-3 py-2 rounded-md bg-blue-200 text-blue-800 hover:bg-blue-300 transition-colors">
              Next<i class="fas fa-chevron-right ml-1"></i>
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Notes Modal (hidden by default) -->
  <div id="notesModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
      <h3 class="text-xl font-semibold mb-4 text-blue-800" id="modalTitle">Diagnosis Notes</h3>
      <textarea id="notesTextarea" class="w-full h-40 p-2 border border-gray-300 rounded-md mb-4" placeholder="Enter your diagnosis notes here..."></textarea>
      <div class="flex items-start mb-4">
        <input type="checkbox" id="recommendFollowupCheckbox" class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded mr-2">
        <label for="recommendFollowupCheckbox" class="text-sm text-gray-700">Recommend another consultation?</label>
      </div>
      <input type="hidden" id="currentAppointmentId">
      <input type="hidden" id="isEditMode">
      <div class="flex justify-end space-x-2">
        <button onclick="closeNotesModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">Close</button>
        <button id="saveButton" onclick="saveNotes()" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">Save Diagnosis</button>
      </div>
    </div>
  </div>

  <!-- Counseling Notes Modal (hidden by default) -->
  <div id="counselingNotesModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
      <h3 class="text-xl font-semibold mb-4 text-purple-700" id="counselingModalTitle">Counseling Notes</h3>
      <textarea id="counselingNotesTextarea" class="w-full h-48 p-2 border border-gray-300 rounded-md mb-4" placeholder="Enter confidential counseling notes..."></textarea>
      <input type="hidden" id="counselingAppointmentId">
      <input type="hidden" id="counselingStudentName">
      <input type="hidden" id="counselingConsultantName">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <button id="downloadCounselingNotesButton" onclick="downloadCounselingNotesPDF()" class="inline-flex items-center justify-center px-4 py-2 bg-purple-100 text-purple-700 rounded-md hover:bg-purple-200 text-sm font-medium" style="display:none;">
          <i class="fas fa-file-download mr-2"></i>
          Download PDF
        </button>
        <div class="flex justify-end gap-2">
          <button onclick="closeCounselingNotesModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">Close</button>
          <button onclick="saveCounselingNotes()" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">Save Counseling Notes</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Student Profile Modal -->
  <div id="studentProfileModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-3xl max-h-[90vh] overflow-y-auto">
      <div class="flex justify-between items-center border-b p-4">
        <h3 class="text-xl font-bold text-blue-900" id="studentProfileTitle">Student Profile</h3>
        <button id="closeStudentProfile" class="text-gray-500 hover:text-gray-700">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="p-4 space-y-4">
        <div id="studentBasicInfo" class="bg-blue-50 p-4 rounded border">
          <div class="text-gray-600">Loading profile...</div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Attach click handlers for student profile buttons
    document.querySelectorAll('.student-profile-btn').forEach(btn => {
      btn.addEventListener('click', async () => {
        const username = btn.getAttribute('data-username');
        const fullName = btn.getAttribute('data-fullname');
        const modal = document.getElementById('studentProfileModal');
        const title = document.getElementById('studentProfileTitle');
        const info = document.getElementById('studentBasicInfo');
        title.textContent = `${fullName}`;
        info.innerHTML = '<div class="text-gray-600">Loading profile...</div>';
        modal.classList.remove('hidden');

        try {
          // Basic profile fetch (fallbacks to name if username not available)
          const res = await fetch(`get_user.php?username=${encodeURIComponent(username || '')}`);
          if (res.ok) {
            const data = await res.json();
            if (data && (data.user || data.success)) {
              const u = data.user || {};
              info.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                  <div><span class="text-gray-500">Username:</span> <span class="font-semibold text-blue-900">${username || (u.username || '-') }</span></div>
                  <div><span class="text-gray-500">Name:</span> <span class="font-semibold text-blue-900">${fullName}</span></div>
                  <div><span class="text-gray-500">Email:</span> <span class="font-semibold text-blue-900">${u.email || '-'}</span></div>
                  <div><span class="text-gray-500">Grade & Section:</span> <span class="font-semibold text-blue-900">${[u.grade_level, u.section].filter(Boolean).join(' - ') || '-'}</span></div>
                </div>
              `;
            } else {
              info.innerHTML = '<div class="text-gray-600">Profile details unavailable.</div>';
            }
          } else {
            info.innerHTML = '<div class="text-gray-600">Profile details unavailable.</div>';
          }
        } catch (e) {
          info.innerHTML = '<div class="text-gray-600">Profile details unavailable.</div>';
        }

      });
    });

    document.getElementById('closeStudentProfile').addEventListener('click', () => {
      document.getElementById('studentProfileModal').classList.add('hidden');
    });







    function confirmRejection(requestId) {
      Swal.fire({
        title: 'Are you sure you want to decline this request?',
        text: "Please provide a reason for the rejection.",
        input: 'textarea',
        inputPlaceholder: 'Enter rejection reason...',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, decline it!',
      }).then((result) => {
        if (result.isConfirmed && result.value.trim() !== '') {
          window.location.href = 'reject_request.php?id=' + requestId + '&reason=' + encodeURIComponent(result.value.trim());
        } else if (result.isConfirmed) {
          Swal.fire('Error', 'You must provide a rejection reason.', 'error');
        }
      });
    }

    function confirmCancellation(requestId) {
      Swal.fire({
        title: 'Cancel Consultation?',
        text: "This will mark the consultation as cancelled. Please provide a reason.",
        input: 'textarea',
        inputPlaceholder: 'Enter cancellation reason (e.g., Student did not attend, No response, etc.)...',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f97316',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, cancel it!',
      }).then((result) => {
        if (result.isConfirmed && result.value.trim() !== '') {
          window.location.href = 'cancel_consultation.php?id=' + requestId + '&reason=' + encodeURIComponent(result.value.trim());
        } else if (result.isConfirmed) {
          Swal.fire('Error', 'You must provide a cancellation reason.', 'error');
        }
      });
    }

    function showNotesModal(appointmentId, currentNotes, isEditMode, recommendFollowup) {
      document.getElementById('notesTextarea').value = currentNotes;
      document.getElementById('currentAppointmentId').value = appointmentId;
      document.getElementById('isEditMode').value = isEditMode;
      
      const textarea = document.getElementById('notesTextarea');
      const saveButton = document.getElementById('saveButton');
      const modalTitle = document.getElementById('modalTitle');
      const recommendCheckbox = document.getElementById('recommendFollowupCheckbox');
      recommendCheckbox.checked = !!recommendFollowup;
      
      if (isEditMode) {
        // Edit mode
        textarea.readOnly = false;
        textarea.classList.remove('bg-gray-100');
        saveButton.style.display = 'inline-block';
        modalTitle.textContent = 'Edit Diagnosis Notes';
        recommendCheckbox.disabled = false;
      } else {
        // View mode
        textarea.readOnly = true;
        textarea.classList.add('bg-gray-100');
        saveButton.style.display = 'none';
        modalTitle.textContent = 'View Diagnosis Notes';
        recommendCheckbox.disabled = true;
      }
      
      document.getElementById('notesModal').classList.remove('hidden');
    }

    function closeNotesModal() {
      document.getElementById('notesModal').classList.add('hidden');
      const recommendCheckbox = document.getElementById('recommendFollowupCheckbox');
      recommendCheckbox.checked = false;
      recommendCheckbox.disabled = false;
    }

    function saveNotes() {
      const appointmentId = document.getElementById('currentAppointmentId').value;
      const notes = document.getElementById('notesTextarea').value;
      const isEditMode = document.getElementById('isEditMode').value;
      const recommendFollowup = document.getElementById('recommendFollowupCheckbox').checked ? 1 : 0;
      
      // Check if user has permission to edit
      if (!isEditMode) {
        Swal.fire('Error', 'You do not have permission to edit these notes.', 'error');
        return;
      }
      
      // Send the data to the server via AJAX
      fetch('save_notes.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id=${appointmentId}&notes=${encodeURIComponent(notes)}&recommend_followup=${recommendFollowup}`
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          Swal.fire('Success', 'Notes saved successfully!', 'success').then(() => {
            location.reload(); // Refresh the page to show the updated notes
          });
        } else {
          Swal.fire('Error', 'Failed to save notes: ' + data.message, 'error');
        }
      })
      .catch(error => {
        Swal.fire('Error', 'An error occurred while saving notes.', 'error');
      });
    }

    function showCounselingNotesModal(appointmentId, hasExistingNotes, isAssignedConsultant, studentName, acceptedBy) {
      const textarea = document.getElementById('counselingNotesTextarea');
      const downloadButton = document.getElementById('downloadCounselingNotesButton');
      const modalTitle = document.getElementById('counselingModalTitle');

      textarea.value = '';
      textarea.placeholder = hasExistingNotes ? 'Loading counseling notes...' : 'Enter confidential counseling notes...';
      downloadButton.style.display = 'none';

      const canEdit = !!isAssignedConsultant;
      const saveButton = document.querySelector('#counselingNotesModal button[onclick="saveCounselingNotes()"]');
      const textareaElement = document.getElementById('counselingNotesTextarea');

      if (saveButton) {
        saveButton.style.display = canEdit ? 'inline-flex' : 'none';
      }

      if (textareaElement) {
        textareaElement.readOnly = !canEdit;
        if (canEdit) {
          textareaElement.classList.remove('bg-gray-100');
        } else {
          textareaElement.classList.add('bg-gray-100');
        }
      }

      document.getElementById('counselingAppointmentId').value = appointmentId;
      document.getElementById('counselingStudentName').value = studentName ? studentName : '';
      document.getElementById('counselingConsultantName').value = acceptedBy ? acceptedBy : '';

      modalTitle.textContent = hasExistingNotes ? 'View Counseling Notes' : 'Add Counseling Notes';
      document.getElementById('counselingNotesModal').classList.remove('hidden');

      if (hasExistingNotes) {
        fetch(`get_counseling_notes.php?id=${encodeURIComponent(appointmentId)}`)
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              textarea.value = data.notes || '';
              textarea.placeholder = 'Enter confidential counseling notes...';
              const consultantField = document.getElementById('counselingConsultantName');
              if (consultantField) {
                consultantField.value = data.accepted_by || consultantField.value;
              }
              if (textarea.value.trim() !== '') {
                downloadButton.style.display = 'inline-flex';
              }
            } else {
              closeCounselingNotesModal();
              Swal.fire('Error', data.message || 'Unable to load counseling notes.', 'error');
            }
          })
          .catch(() => {
            closeCounselingNotesModal();
            Swal.fire('Error', 'An error occurred while fetching counseling notes.', 'error');
          });
      }
    }

    function closeCounselingNotesModal() {
      document.getElementById('counselingNotesModal').classList.add('hidden');
      const textarea = document.getElementById('counselingNotesTextarea');
      textarea.value = '';
      textarea.readOnly = false;
      textarea.classList.remove('bg-gray-100');
      textarea.placeholder = 'Enter confidential counseling notes...';
      document.getElementById('counselingAppointmentId').value = '';
      document.getElementById('counselingStudentName').value = '';
      document.getElementById('counselingConsultantName').value = '';
      const downloadButton = document.getElementById('downloadCounselingNotesButton');
      downloadButton.style.display = 'none';
      const saveButton = document.querySelector('#counselingNotesModal button[onclick="saveCounselingNotes()"]');
      if (saveButton) {
        saveButton.style.display = 'inline-flex';
      }
    }

    function saveCounselingNotes() {
      const appointmentId = document.getElementById('counselingAppointmentId').value;
      const notes = document.getElementById('counselingNotesTextarea').value;

      if (!appointmentId) {
        Swal.fire('Error', 'Invalid appointment reference.', 'error');
        return;
      }

      fetch('save_counseling_notes.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id=${appointmentId}&notes=${encodeURIComponent(notes)}`
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          Swal.fire('Success', 'Counseling notes saved successfully!', 'success').then(() => {
            location.reload();
          });
        } else {
          Swal.fire('Error', 'Failed to save counseling notes: ' + data.message, 'error');
        }
      })
      .catch(() => {
        Swal.fire('Error', 'An error occurred while saving counseling notes.', 'error');
      });
    }

    const THERACARE_LOGO_SRC = 'theracarelogo.png';
    let cachedTheraLogo = null;
    function loadTheraLogo() {
      return new Promise((resolve, reject) => {
        if (cachedTheraLogo) {
          resolve(cachedTheraLogo);
          return;
        }
        const img = new Image();
        img.onload = () => {
          cachedTheraLogo = img;
          resolve(img);
        };
        img.onerror = reject;
        img.src = THERACARE_LOGO_SRC;
      });
    }

    async function downloadCounselingNotesPDF() {
      const notes = document.getElementById('counselingNotesTextarea').value;
      if (!notes.trim()) {
        Swal.fire('Notice', 'No counseling notes available to download.', 'info');
        return;
      }

      const studentName = document.getElementById('counselingStudentName').value || 'Student';
      const consultantName = document.getElementById('counselingConsultantName').value || 'Consultant';

      if (!window.jspdf || !window.jspdf.jsPDF) {
        Swal.fire('Error', 'PDF generator is unavailable.', 'error');
        return;
      }

      const { jsPDF } = window.jspdf;
      const doc = new jsPDF();
      let currentY = 25;
      try {
        const logo = await loadTheraLogo();
        doc.addImage(logo, 'PNG', 88, 10, 34, 34);
        currentY = 55;
      } catch (error) {
        console.warn('Unable to load TheraCare logo.', error);
      }

      doc.setFont('helvetica', 'bold');
      doc.setFontSize(18);
      doc.text('Counseling Notes', 105, currentY, { align: 'center' });

      currentY += 12;
      doc.setFontSize(12);
      doc.setFont('helvetica', 'normal');
      doc.text(`Generated on: ${new Date().toLocaleString()}`, 20, currentY);
      currentY += 10;
      doc.text(`Student: ${studentName}`, 20, currentY);
      currentY += 8;
      doc.text(`Consultant: ${consultantName}`, 20, currentY);

      currentY += 12;
      doc.setFont('helvetica', 'bold');
      doc.text('Confidential Notes:', 20, currentY);

      currentY += 10;
      doc.setFont('helvetica', 'normal');
      const wrappedNotes = doc.splitTextToSize(notes, 170);
      doc.text(wrappedNotes, 20, currentY);

      const safeStudent = studentName.replace(/\s+/g, '_');
      const fileName = `CounselingNotes_${safeStudent}_${new Date().toISOString().slice(0,10)}.pdf`;
      doc.save(fileName);
    }

    document.addEventListener('DOMContentLoaded', () => {
      const counselingNotesTextarea = document.getElementById('counselingNotesTextarea');
      const downloadButton = document.getElementById('downloadCounselingNotesButton');

      if (counselingNotesTextarea && downloadButton) {
        counselingNotesTextarea.addEventListener('input', () => {
          if (counselingNotesTextarea.value.trim() !== '') {
            downloadButton.style.display = 'inline-flex';
          } else {
            downloadButton.style.display = 'none';
          }
        });
      }
    });
  </script>


  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <style>
    .chart-container { height: 280px; }
    .filter-btn.active { 
      background-color: #3b82f6; 
      color: white;
      box-shadow: inset 0 0 0 1px rgba(59, 130, 246, 0.5);
    }
    .mood-entry:nth-child(even) { background-color: #f8fafc; }
    .mood-entry:hover { background-color: #f1f5f9; }
    .note-preview {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .progress-bar {
      height: 10px;
      background-color: #e5e7eb;
      border-radius: 5px;
      overflow: hidden;
    }
    .progress-fill {
      height: 100%;
      background-color: #3b82f6;
      transition: width 0.3s ease;
    }
    .category-card {
      transition: all 0.3s ease;
    }
    .category-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .swal-wide-modal {
      width: 1000px !important;
      max-width: 90vw !important;
    }
    @media (max-width: 768px) {
      .swal-wide-modal {
        width: 95vw !important;
      }
    }
  </style>
  <script>


  </script>

</body>
</html>