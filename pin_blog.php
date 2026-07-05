<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in to pin/unpin posts.']);
    exit();
}

// Check if post_id and is_pinned are provided
if (!isset($_POST['post_id']) || !isset($_POST['is_pinned'])) {
    echo json_encode(['success' => false, 'message' => 'Post ID and pin status are required.']);
    exit();
}

$post_id = intval($_POST['post_id']);
$is_pinned = intval($_POST['is_pinned']);

// Validate post_id
if ($post_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid post ID.']);
    exit();
}

// Validate is_pinned (should be 0 or 1)
if ($is_pinned !== 0 && $is_pinned !== 1) {
    echo json_encode(['success' => false, 'message' => 'Invalid pin status.']);
    exit();
}

require_once __DIR__ . '/config.php';

try {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // First, check if the post exists and get the author
    $check_stmt = $conn->prepare("SELECT blog_id, username FROM community_blog_tbl WHERE blog_id = ?");
    $check_stmt->bind_param("i", $post_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows === 0) {
        $check_stmt->close();
        $conn->close();
        echo json_encode(['success' => false, 'message' => 'Post not found.']);
        exit();
    }
    
    $post_data = $result->fetch_assoc();
    $check_stmt->close();
    
    // Check if user is the author of the post, is an admin, or is a consultant
    $current_user = $_SESSION['username'];
    $user_type = $_SESSION['user_type'] ?? '';
    
    if ($post_data['username'] !== $current_user && $user_type !== 'admin' && $user_type !== 'staff') {
        $conn->close();
        echo json_encode(['success' => false, 'message' => 'You can only pin/unpin your own posts.']);
        exit();
    }
    
    // Update the pin status
    $update_stmt = $conn->prepare("UPDATE community_blog_tbl SET is_pinned = ? WHERE blog_id = ?");
    $update_stmt->bind_param("ii", $is_pinned, $post_id);
    
    if ($update_stmt->execute()) {
        $update_stmt->close();
        $conn->close();
        
        $message = $is_pinned ? 'Post has been pinned successfully!' : 'Post has been unpinned successfully!';
        echo json_encode(['success' => true, 'message' => $message]);
    } else {
        $update_stmt->close();
        $conn->close();
        throw new Exception("Failed to update pin status.");
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
