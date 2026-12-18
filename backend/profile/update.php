<?php
// profile/update.php
// GET  -> returns the current user's data (to fill the profile form)
// POST -> updates the current user's username and email
header('Content-Type: application/json; charset=utf-8');

// 1) Make sure the user is logged in (the id comes from the session, never from the form)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in first']);
    exit;
}
$userId = $_SESSION['user_id'];

// 2) Database connection (defines $pdo)
require_once __DIR__ . '/../config/database.php';

try {
    // ----- GET: show current data -----
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $pdo->prepare('SELECT id, username, email, created_at FROM users WHERE id = :id');
        $stmt->execute([':id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'User not found']);
            exit;
        }
        echo json_encode(['success' => true, 'user' => $user]);
        exit;
    }

    // ----- POST: update username + email -----
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    // 3) Validate again on the server (the browser check can be bypassed)
    if ($username === '' || strlen($username) < 3 || strlen($username) > 50) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Username must be 3 to 50 characters']);
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Email is not valid']);
        exit;
    }

    // 4) Make sure no OTHER user already uses this email
    $chk = $pdo->prepare('SELECT 1 FROM users WHERE email = :email AND id <> :id');
    $chk->execute([':email' => $email, ':id' => $userId]);
    if ($chk->fetch()) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'This email is already used by another account']);
        exit;
    }

    // 5) Update with a prepared statement (protects against SQL injection)
    $upd = $pdo->prepare('UPDATE users SET username = :username, email = :email WHERE id = :id');
    $upd->execute([':username' => $username, ':email' => $email, ':id' => $userId]);

    // Keep the session name in sync if login.php stored one
    if (isset($_SESSION['username'])) {
        $_SESSION['username'] = $username;
    }

    echo json_encode(['success' => true, 'message' => 'Profile updated']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
