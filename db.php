<?php
$host = "localhost";
$port = "5432";
$dbname = "task_manager";
$user = "postgres";
$password = "12Basil12";

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "تم الاتصال بقاعدة البيانات بنجاح!";
} catch (PDOException $e) {
    die("فشل الاتصال: " . $e->getMessage());
}
?>