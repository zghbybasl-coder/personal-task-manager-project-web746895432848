<?php
// auth/logout.php
// Ends the session and sends the user back to the login page.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1) Remove all session data
$_SESSION = [];

// 2) Delete the session cookie in the browser
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

// 3) Destroy the session on the server
session_destroy();

// 4) Go back to the login page
header('Location: ../../frontend/index.html');
exit;
