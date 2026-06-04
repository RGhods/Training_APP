<?php
    session_start();

    function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }
    }

    function checkAdmin() {
        if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] == 0) {
            header('Location: index.php');
            exit();
        }
    }

    function checkTeamAccess($team_id) {
        if ($_SESSION['is_admin'] == 0 && $_SESSION['team_id'] !== $team_id) {
            header('Location: index.php');
            exit();
        }
    }

    function checkUserName($username) {
        global $pdo;
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            throw new Exception("Username already exists!");
        }
    }

    function checkEmail($email) {
        global $pdo;
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            throw new Exception("Email address already exists!");
        }
    }

    function validateUserRegistration($username, $email) {
        checkUserName($username);
        checkEmail($email);
    }
?>