<?php
session_start();
require_once __DIR__ . '/../models/userManager.php';

if (isset($_POST['login'])) {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    $userManager = new UserManager();
    $user = $userManager->login($email, $password);

    if ($user) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        header("Location: ../view/catalogue.php");
        exit(); 
    } else {

        header("Location: ../view/login.php?error=invalid");
        exit();
    }
} else {

    header("Location: ../view/login.php");
    exit();
}