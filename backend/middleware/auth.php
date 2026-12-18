<?php
// middleware/auth.php
// Include this at the top of any protected backend file:
//   require_once __DIR__ . '/../middleware/auth.php';
// If the user is not logged in, it stops the request with HTTP 401 and a JSON message.
// If the user is logged in, the script continues and $_SESSION['user_id'] is available.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Please log in first']);
    exit;
}
