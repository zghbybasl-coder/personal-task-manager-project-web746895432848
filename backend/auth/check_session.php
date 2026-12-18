<?php
// auth/check_session.php
// Tells the frontend whether the user is logged in.
// Always answers with HTTP 200 so the JavaScript can simply read "logged_in".
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'success'   => true,
        'logged_in' => true,
        'user'      => [
            'id'       => $_SESSION['user_id'],
            'username' => $_SESSION['username'] ?? null,
        ],
    ]);
} else {
    echo json_encode(['success' => true, 'logged_in' => false]);
}
