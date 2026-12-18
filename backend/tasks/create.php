<?php
// Create a new task for the logged-in user
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../middleware/auth.php';   // must start the session and stop if not logged in
require_once __DIR__ . '/../config/database.php';   // must define $pdo (PDO connection)

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$status      = $_POST['status'] ?? 'Pending';
$priority    = $_POST['priority'] ?? 'Medium';
$dueDate     = $_POST['due_date'] ?? '';
$categoryId  = $_POST['category_id'] ?? '';

$statuses   = ['Pending', 'In Progress', 'Completed'];
$priorities = ['Low', 'Medium', 'High'];

if ($title === '' || strlen($title) > 150) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Title is required (max 150 characters)']);
    exit;
}
if (!in_array($status, $statuses, true) || !in_array($priority, $priorities, true)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid status or priority']);
    exit;
}
$dueDate    = $dueDate === '' ? null : $dueDate;
$categoryId = $categoryId === '' ? null : (int)$categoryId;

try {
    // If a category is chosen, make sure it belongs to this user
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
        'INSERT INTO tasks (user_id, category_id, title, description, status, priority, due_date)
         VALUES (:uid, :cid, :title, :descr, :status, :priority, :due)
         RETURNING id'
    );
    $stmt->execute([
        ':uid' => $userId, ':cid' => $categoryId, ':title' => $title,
        ':descr' => $description, ':status' => $status,
        ':priority' => $priority, ':due' => $dueDate,
    ]);
    echo json_encode(['success' => true, 'message' => 'Task created', 'id' => $stmt->fetchColumn()]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
