<?php
session_start();
header("Content-Type: application/json");

require_once "../config/database.php";

/*
  Assumptions to match with the team's SQL file:
  Table: tasks
  Columns: id, user_id, title, status, due_date
  Status values: pending, in_progress, completed
  database.php creates a PDO variable named $pdo.
  Login stores the user's ID in $_SESSION["user_id"].
*/

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "Please log in first."]);
    exit;
}

$user_id = $_SESSION["user_id"];

// Total tasks
$sql = "SELECT COUNT(*) FROM tasks WHERE user_id = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["user_id" => $user_id]);
$total = $stmt->fetchColumn();

// Completed tasks
$sql = "SELECT COUNT(*) FROM tasks WHERE user_id = :user_id AND status = 'Completed'";
$stmt = $pdo->prepare($sql);
$stmt->execute(["user_id" => $user_id]);
$completed = $stmt->fetchColumn();

// In progress tasks
$sql = "SELECT COUNT(*) FROM tasks WHERE user_id = :user_id AND status = 'In Progress'";
$stmt = $pdo->prepare($sql);
$stmt->execute(["user_id" => $user_id]);
$in_progress = $stmt->fetchColumn();

// Pending tasks
$sql = "SELECT COUNT(*) FROM tasks WHERE user_id = :user_id AND status = 'Pending'";
$stmt = $pdo->prepare($sql);
$stmt->execute(["user_id" => $user_id]);
$pending = $stmt->fetchColumn();

// Upcoming tasks: today and the next 3 days
$sql = "SELECT COUNT(*) FROM tasks
        WHERE user_id = :user_id
        AND due_date >= CURRENT_DATE
        AND due_date <= CURRENT_DATE + INTERVAL '3 days'
        AND status != 'Completed'";
$stmt = $pdo->prepare($sql);
$stmt->execute(["user_id" => $user_id]);
$upcoming = $stmt->fetchColumn();

// Overdue tasks
$sql = "SELECT COUNT(*) FROM tasks
        WHERE user_id = :user_id
        AND due_date < CURRENT_DATE
        AND status != 'Completed'";
$stmt = $pdo->prepare($sql);
$stmt->execute(["user_id" => $user_id]);
$overdue = $stmt->fetchColumn();

// List of upcoming tasks
$sql = "SELECT title, due_date FROM tasks
        WHERE user_id = :user_id
        AND due_date >= CURRENT_DATE
        AND due_date <= CURRENT_DATE + INTERVAL '3 days'
        AND status != 'Completed'
        ORDER BY due_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute(["user_id" => $user_id]);
$upcoming_tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// List of overdue tasks
$sql = "SELECT title, due_date FROM tasks
        WHERE user_id = :user_id
        AND due_date < CURRENT_DATE
        AND status != 'Completed'
        ORDER BY due_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute(["user_id" => $user_id]);
$overdue_tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "stats" => [
        "total" => (int)$total,
        "completed" => (int)$completed,
        "in_progress" => (int)$in_progress,
        "pending" => (int)$pending,
        "upcoming" => (int)$upcoming,
        "overdue" => (int)$overdue
    ],
    "upcoming_tasks" => $upcoming_tasks,
    "overdue_tasks" => $overdue_tasks
]);
?>
