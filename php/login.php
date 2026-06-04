<?php
    session_start();
   /* if(isset($_SESSION['user_id'])) {
        header('Location:\MYPROJEKT\php\index.php');
        exit;
    }*/

     require_once 'config.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        //b jaye if paiieni in ro bezaram, chon k hashtak psw ra bardashtam k bebeinam dorost kar mikone 
        if ($user && password_verify($password, $user['password'])) {
        //  $_SESSION['user_id'] = $user['user_id'];
            //$_SESSION['is_admin'] = $user['is_admin'];
            //$_SESSION['team_id'] = $user['team_id'];
        
        //if ($user && $password == $user['password']) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['is_admin'] = $user['is_admin'];
            $_SESSION['team_id'] = $user['team_id'];
            $_SESSION['username'] = $user['username'];
            
            header('Location:\MYPROJEKT\php\index.php');
            
            echo "Login succeded";
            
            exit();
        } else {
            header('Location: login.php?error=1');
            echo "Login denied";
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>CBM Login</title>
    <link rel="stylesheet" href="css/auth.css">
<style>
 
    body {
        font-family:'Times New Roman', Times, serif, Arial, sans-serif;
        line-height: 1.6;
        background-color: #037c74;
    }

    .auth-container{
        max-width: 400px;
        margin: 20px auto;
        padding: 20px;
        border-radius: 5px;
        background-color: #10ada3;
        margin-bottom: 25px;
        border: 1px solid #ddd;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
    }

    .form-group input {
        width: 90%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-bottom: 10px;
    }
    .form-group button {
        width: 90%;
        padding: 10px;
        background: #007bff;
        color: white;
        border: 2px solid #007bff;
        border-radius: 4px;
        cursor: pointer;
        margin: 10px;
}
    .error {
        color: rgb(255, 42, 0);
        font-weight: bold;
    }
</style>
</head>
<body>
    <div class="auth-container">
        <h2>Login</h2>
        <form action="login.php" method="POST" class="form-group">
            <div class="form-group">
                <label for="username">Benutzername:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Passwort:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Einloggen</button>
        </form>
    </div>
</body>
</html>
