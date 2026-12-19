<?php
require __DIR__ . '/../middleware/auth.php';
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
$stmt = $pdo->prepare("INSERT INTO reminders (task_id, user_id, remind_at) VALUES (?, ?, ?)");
$stmt->execute([(int)$data['task_id'], $_SESSION['user_id'], $data['remind_at']]);
echo json_encode(['success' => true]);
