<?php

session_start();


require __DIR__ . '/../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        die("من فضلك اكتب اسم المستخدم وكلمة المرور!");
    }

    try {
       
        $sql = "SELECT id, username, password FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':username' => $username]);
        
        // جلب بيانات المستخدم لو موجود
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

       
        if ($user && password_verify($password, $user['password'])) {
            
           
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

         
            header("Location: ../../frontend/tasks.html"); 
            exit();
        } else {
            die("اسم المستخدم أو كلمة المرور غير صحيحة!");
        }

    } catch (PDOException $e) {
        die("حدث خطأ: " . $e->getMessage());
    }
}
?>