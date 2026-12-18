<?php
// 1. استدعاء ملف الاتصال بقاعدة البيانات
require __DIR__ . '/../config/database.php';

// 2. التأكد إن الصفحة اتفتحت عن طريق زرار الفورم (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // استقبال البيانات من الفورم وتنضيف المسافات الزيادة
    $username         = trim($_POST['username']);
    $email            = trim($_POST['email']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    //بيتاكد بس من وجود بينات وفي نفس الوقت عمل الهاش لتشفير الباسورد
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        die("من فضلك املأ جميع الخانات!");
    }

    if ($password !== $confirm_password) {
        die("كلمة المرور وتأكيد كلمة المرور غير متطابقين!");
    }

    // تشفير الباسورد
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

   
    try {
        $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':password' => $hashed_password
        ]);

       
        header("Location: ../../frontend/index.html?registered=success");
        exit();

    } catch (PDOException $e) {
     
        if ($e->getCode() == '23505') {
            die("هذا البريد الإلكتروني مسجل بالفعل!");
        } else {
            die("حدث خطأ: " . $e->getMessage());
        }
    }
}
?>