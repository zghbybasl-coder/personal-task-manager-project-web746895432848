<?php
// profile/change_password.php
// Changes the password after checking the old one.
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in first']);
    exit;
}
$userId = $_SESSION['user_id'];

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$old     = $_POST['old_password'] ?? '';
$new     = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// Validate input
if ($old === '' || $new === '' || $confirm === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}
if (strlen($new) < 8) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'New password must be at least 8 characters']);
    exit;
}
if ($new !== $confirm) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'New password and confirmation do not match']);
    exit;
}
if ($old === $new) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'New password must be different from the old one']);
    exit;
}

try {
    // 1) Get the stored hash of the current password
    $stmt = $pdo->prepare('SELECT password FROM users WHERE id = :id');
    $stmt->execute([':id' => $userId]);
    $hash = $stmt->fetchColumn();

    // 2) Check the old password against the stored hash
    if (!$hash || !password_verify($old, $hash)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Old password is incorrect']);
        exit;
    }

    // 3) Hash the new password and save it
    $newHash = password_hash($new, PASSWORD_DEFAULT);
    $upd = $pdo->prepare('UPDATE users SET password = :p WHERE id = :id');
    $upd->execute([':p' => $newHash, ':id' => $userId]);

    echo json_encode(['success' => true, 'message' => 'Password changed']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
