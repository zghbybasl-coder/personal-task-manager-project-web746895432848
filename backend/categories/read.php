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

require_method('GET');
$userId = (int) $_SESSION['user_id'];

try {
    // connection ready from database.php

    $sql = 'SELECT c.id, c.name, c.created_at, COUNT(t.id) AS task_count
            FROM categories c
            LEFT JOIN tasks t ON t.category_id = c.id AND t.user_id = c.user_id
            WHERE c.user_id = :user_id';
    $params = [':user_id' => $userId];

    if (isset($_GET['id'])) {
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            json_response(['success' => false, 'message' => 'Invalid category id.'], 400);
        }
        $sql .= ' AND c.id = :id';
        $params[':id'] = $id;
    }

    $sql .= ' GROUP BY c.id, c.name, c.created_at ORDER BY c.name ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    foreach ($rows as &$row) {
        $row['id'] = (int) $row['id'];
        $row['task_count'] = (int) $row['task_count'];
    }
    unset($row);

    if (isset($_GET['id']) && !$rows) {
        json_response(['success' => false, 'message' => 'Category not found.'], 404);
    }

    json_response(['success' => true, 'data' => $rows]);
} catch (PDOException $e) {
    json_response(['success' => false, 'message' => 'Database error.'], 500);
}
