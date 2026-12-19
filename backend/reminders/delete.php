<?php
require __DIR__ . '/../middleware/auth.php';
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
$stmt = $pdo->prepare("DELETE FROM reminders WHERE id = ? AND user_id = ?");
$stmt->execute([(int)$data['id'], $_SESSION['user_id']]);
echo json_encode(['success' => true]);
