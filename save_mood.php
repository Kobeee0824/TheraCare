<?php
// Start output buffering to prevent accidental output
ob_start();

require_once 'includes.php';
session_start();

// Set JSON header right away
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    // Verify user is logged in
    if (empty($_SESSION['username'])) {
        throw new Exception('User not authenticated', 401);
    }
    $username = $_SESSION['username'];

    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method', 405);
    }

    // Get raw input
    $rawInput = file_get_contents('php://input');
    
    // Parse input based on Content-Type header
    if (strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
        $data = json_decode($rawInput, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON data', 400);
        }
    } else {
        // Fall back to regular POST data
        $data = $_POST;
    }

    // Validate required fields
    $required = ['mood_level', 'notes'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            throw new Exception(ucfirst($field) . ' is required', 400);
        }
    }

    $mood_level = (int)$data['mood_level'];
    $notes = trim($data['notes']);

    // Validate mood level range
    if ($mood_level < 1 || $mood_level > 5) {
        throw new Exception('Invalid mood level (must be 1-5)', 400);
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO mood_entries (username, mood_level, notes, entry_date) VALUES (?, ?, ?, NOW())");
    if (!$stmt) {
        throw new Exception('Database prepare failed', 500);
    }

    $stmt->bind_param("sis", $username, $mood_level, $notes);
    
    if (!$stmt->execute()) {
        throw new Exception('Database execute failed', 500);
    }

    $response = [
        'success' => true,
        'message' => 'Mood saved successfully',
        'entry_id' => $stmt->insert_id
    ];

} catch (Exception $e) {
    http_response_code($e->getCode() ?: 400);
    $response['message'] = $e->getMessage();
    error_log('Mood Tracker Error: ' . $e->getMessage());
}

// Ensure clean output
ob_end_clean();
echo json_encode($response);
exit;
?>