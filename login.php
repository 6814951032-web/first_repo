<?php
require 'db_config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

  
    if (empty($email) || empty($password)) {
        echo "All fields are required.";
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        
        if (password_verify($password, $user['password'])) {
          
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            header("Refresh:3; url=dashboard.php");
            echo "Login successful! You will be redirected in 3 seconds.";
            exit; 
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "Invalid email.";
    }
}   
?>
