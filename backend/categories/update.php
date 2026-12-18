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

$id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    json_response(['success' => false, 'message' => 'Invalid category id.'], 400);
}

[$name, $error] = validate_category_name($input['name'] ?? '');
if ($error !== null) {
    json_response(['success' => false, 'message' => $error], 422);
}

try {
    // connection ready from database.php

    $own = $pdo->prepare('SELECT id FROM categories WHERE id = :id AND user_id = :u');
    $own->execute([':id' => $id, ':u' => $userId]);
    if (!$own->fetch()) {
        json_response(['success' => false, 'message' => 'Category not found.'], 404);
    }

    $dup = $pdo->prepare('SELECT id FROM categories WHERE user_id = :u AND name = :n AND id <> :id LIMIT 1');
    $dup->execute([':u' => $userId, ':n' => $name, ':id' => $id]);
    if ($dup->fetch()) {
        json_response(['success' => false, 'message' => 'You already have a category with this name.'], 409);
    }

    $stmt = $pdo->prepare('UPDATE categories SET name = :n WHERE id = :id AND user_id = :u');
    $stmt->execute([':n' => $name, ':id' => $id, ':u' => $userId]);

    json_response([
        'success' => true,
        'message' => 'Category updated successfully.',
        'data'    => ['id' => $id, 'name' => $name],
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        json_response(['success' => false, 'message' => 'You already have a category with this name.'], 409);
    }
    json_response(['success' => false, 'message' => 'Database error.'], 500);
}
