<?php
session_start();
require_once 'config.php';
require_once 'auth_check.php';
// Check if user is admin
//if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] == 0) {
//    header('Location: login.php');
//    exit();
//}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    

   /* try {
        $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, email, password, is_admin) VALUES (?, ?, ?, ?, ?, 0)");
        $stmt->execute([$username, $firstname, $lastname, $email, $password]);
        header('Location: \MYPROJEKT\php\login.php');
        exit();
    } catch (PDOException $e) {
        //header('Location: register.php?error=1');
        exit();
    }*/
//}

    try {
        validateUserRegistration($username, $email);
        $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, email, password, is_admin) VALUES (?, ?, ?, ?, ?, 0)");
        $stmt->execute([$username, $firstname, $lastname, $email, $password]);
        header('Location: \MYPROJEKT\php\login.php');
        exit();
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        // Handle the error message as needed
        exit($error_message);
    }
}
?>
