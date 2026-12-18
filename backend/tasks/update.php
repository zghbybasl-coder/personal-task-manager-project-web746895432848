<?php
// Update a task (all fields, or only the status when "status_only" is sent)
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$id         = (int)($_POST['id'] ?? 0);
$statuses   = ['Pending', 'In Progress', 'Completed'];
$priorities = ['Low', 'Medium', 'High'];

if ($id <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Task id is required']);
    exit;
}

try {
    // Quick status change from the tasks list
    if (isset($_POST['status_only'])) {
        $status = $_POST['status'] ?? '';
        if (!in_array($status, $statuses, true)) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Invalid status']);
            exit;
        }
        $stmt = $pdo->prepare('UPDATE tasks SET status = :s WHERE id = :id AND user_id = :uid');
        $stmt->execute([':s' => $status, ':id' => $id, ':uid' => $userId]);
        echo json_encode(['success' => $stmt->rowCount() > 0, 'message' => 'Status updated']);
        exit;
    }

    // Full edit
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status      = $_POST['status'] ?? 'Pending';
    $priority    = $_POST['priority'] ?? 'Medium';
    $dueDate     = $_POST['due_date'] ?? '';
    $categoryId  = $_POST['category_id'] ?? '';

    if ($title === '' || strlen($title) > 150 ||
        !in_array($status, $statuses, true) || !in_array($priority, $priorities, true)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Invalid task data']);
        exit;
    }
    $dueDate    = $dueDate === '' ? null : $dueDate;
    $categoryId = $categoryId === '' ? null : (int)$categoryId;

    if ($categoryId !== null) {
        $chk = $pdo->prepare('SELECT 1 FROM categories WHERE id = :cid AND user_id = :uid');
        $chk->execute([':cid' => $categoryId, ':uid' => $userId]);
        if (!$chk->fetch()) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Category not found']);
            exit;
        }
    }

    $stmt = $pdo->prepare(
        'UPDATE tasks
         SET title = :title, description = :descr, status = :status,
             priority = :priority, due_date = :due, category_id = :cid
         WHERE id = :id AND user_id = :uid'
    );
    $stmt->execute([
        ':title' => $title, ':descr' => $description, ':status' => $status,
        ':priority' => $priority, ':due' => $dueDate, ':cid' => $categoryId,
        ':id' => $id, ':uid' => $userId,
    ]);
    echo json_encode(['success' => true, 'message' => 'Task updated']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
