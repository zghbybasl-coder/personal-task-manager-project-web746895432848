<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth.php';

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method);
        json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
    }
}

function get_input(): array
{
    $raw = file_get_contents('php://input');
    if ($raw !== false && $raw !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }
    }
    return $_POST;
}


require_method('POST');
$userId = (int) $_SESSION['user_id'];

$input = get_input();
$id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    json_response(['success' => false, 'message' => 'Invalid category id.'], 400);
}

try {
    // connection ready from database.php

    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = :id AND user_id = :u');
    $stmt->execute([':id' => $id, ':u' => $userId]);

    if ($stmt->rowCount() === 0) {
        json_response(['success' => false, 'message' => 'Category not found.'], 404);
    }

    json_response(['success' => true, 'message' => 'Category deleted successfully.']);
} catch (PDOException $e) {
    json_response(['success' => false, 'message' => 'Database error.'], 500);
}
