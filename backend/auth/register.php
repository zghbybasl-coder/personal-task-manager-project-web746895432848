<?php
// 1. Include the database connection file
require __DIR__ . '/../config/database.php';

// 2. Make sure the page was submitted through the form (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive the form data and trim extra spaces
    $username         = trim($_POST['username']);
    $email            = trim($_POST['email']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    //Check the data exists and hash the password
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        die("Please fill in all fields!");
    }

    if ($password !== $confirm_password) {
        die("Password and password confirmation do not match!");
    }

    // Hash the password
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
            die("This email is already registered!");
        } else {
            die("An error occurred: " . $e->getMessage());
        }
    }
}
?>