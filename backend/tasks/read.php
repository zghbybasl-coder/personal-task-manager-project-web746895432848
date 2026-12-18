<?php
// Read tasks of the logged-in user. Use ?id=5 to get a single task.
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';

$userId = $_SESSION['user_id'];

try {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare(
            'SELECT t.*, c.name AS category_name
             FROM tasks t LEFT JOIN categories c ON c.id = t.category_id
             WHERE t.id = :id AND t.user_id = :uid'
        );
        $stmt->execute([':id' => (int)$_GET['id'], ':uid' => $userId]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$task) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Task not found']);
            exit;
        }
        echo json_encode(['success' => true, 'task' => $task]);
        exit;
    }

    $stmt = $pdo->prepare(
        'SELECT t.*, c.name AS category_name
         FROM tasks t LEFT JOIN categories c ON c.id = t.category_id
         WHERE t.user_id = :uid
         ORDER BY t.due_date ASC NULLS LAST, t.created_at DESC'
    );
    $stmt->execute([':uid' => $userId]);
    echo json_encode(['success' => true, 'tasks' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
