<?php
// refresh_session.php
session_start();

// Regenerate session ID to ensure session is fresh
session_regenerate_id(true);

echo json_encode(['success' => true]);
?>
