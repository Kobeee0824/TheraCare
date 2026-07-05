<?php
session_start();

// Restrict access to admins and consultants
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'staff')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied. Admin or consultant privileges required.']);
    exit();
}

// Check if post_id is provided
if (!isset($_POST['post_id']) || empty($_POST['post_id'])) {
    echo json_encode(['success' => false, 'message' => 'Post ID is required.']);
    exit();
}

$post_id = intval($_POST['post_id']);

// Validate post_id
if ($post_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid post ID.']);
    exit();
}

require_once __DIR__ . '/config.php';

try {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // First, check if the post exists
    $check_stmt = $conn->prepare("SELECT blog_id, content FROM community_blog_tbl WHERE blog_id = ?");
    $check_stmt->bind_param("i", $post_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows === 0) {
        $check_stmt->close();
        $conn->close();
        echo json_encode(['success' => false, 'message' => 'Post not found.']);
        exit();
    }
    
    $check_stmt->close();
    
    // Instead of deleting, update the post with the footprint message
    $footprint_message = "This post has been removed by the admin because it violated the student handbook policy.";
    $update_stmt = $conn->prepare("UPDATE community_blog_tbl SET content = ?, is_deleted = 1 WHERE blog_id = ?");
    $update_stmt->bind_param("si", $footprint_message, $post_id);
    
    if ($update_stmt->execute()) {
        $update_stmt->close();
        $conn->close();
        echo json_encode(['success' => true, 'message' => 'Post has been removed successfully.']);
    } else {
        $update_stmt->close();
        $conn->close();
        throw new Exception("Failed to remove the post.");
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>