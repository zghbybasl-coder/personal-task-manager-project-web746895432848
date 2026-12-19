<?php

session_start();


require __DIR__ . '/../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        die("Please enter your username and password!");
    }

    try {
       
        $sql = "SELECT id, username, password FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':username' => $username]);
        
        // Fetch the user data if it exists
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

       
        if ($user && password_verify($password, $user['password'])) {
            
           
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

         
            header("Location: ../../frontend/tasks.html"); 
            exit();
        } else {
            die("Username or password is incorrect!");
        }

    } catch (PDOException $e) {
        die("An error occurred: " . $e->getMessage());
    }
}
?>