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

function validate_category_name($name): array
{
    $name = is_string($name) ? trim(preg_replace('/\s+/u', ' ', $name)) : '';
    $length = mb_strlen($name, 'UTF-8');

    if ($length === 0) {
        return [$name, 'Category name is required.'];
    }
    if ($length < 2) {
        return [$name, 'Category name must be at least 2 characters.'];
    }
    if ($length > 50) {
        return [$name, 'Category name must not exceed 50 characters.'];
    }
    return [$name, null];
}

require_method('POST');
$userId = (int) $_SESSION['user_id'];

$input = get_input();
[$name, $error] = validate_category_name($input['name'] ?? '');
if ($error !== null) {
    json_response(['success' => false, 'message' => $error], 422);
}

try {
    // connection ready from database.php

    $check = $pdo->prepare('SELECT id FROM categories WHERE user_id = :u AND name = :n LIMIT 1');
    $check->execute([':u' => $userId, ':n' => $name]);
    if ($check->fetch()) {
        json_response(['success' => false, 'message' => 'You already have a category with this name.'], 409);
    }

    $stmt = $pdo->prepare('INSERT INTO categories (user_id, name) VALUES (:u, :n)');
    $stmt->execute([':u' => $userId, ':n' => $name]);

    json_response([
        'success' => true,
        'message' => 'Category created successfully.',
        'data'    => ['id' => (int) $pdo->lastInsertId(), 'name' => $name, 'task_count' => 0],
    ], 201);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        json_response(['success' => false, 'message' => 'You already have a category with this name.'], 409);
    }
    json_response(['success' => false, 'message' => 'Database error.'], 500);
}
