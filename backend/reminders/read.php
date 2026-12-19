<?php
require __DIR__ . '/../middleware/auth.php';
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
$stmt = $pdo->prepare("SELECT r.id, r.remind_at, t.title FROM reminders r JOIN tasks t ON t.id = r.task_id WHERE r.user_id = ? ORDER BY r.remind_at");
$stmt->execute([$_SESSION['user_id']]);
echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
