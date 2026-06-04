<?php
session_start();
require_once 'config.php';
require_once 'auth_check.php';

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search_player'])) {
    $player_id = $_POST['player_id'];
    $team_id = $_POST['team_id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $jersey_number = $_POST['jersey_number'];
    
    $stmt = $pdo->prepare("SELECT p.*, t.team_name 
                          FROM players p 
                          JOIN teams t ON p.team_id = t.team_id 
                          WHERE p.player_id = ? AND p.team_id = ? AND p.firstname = ? AND p.lastname = ? AND p.jersey_number = ?");
    $stmt->execute([$player_id, $team_id, $firstname, $lastname, $jersey_number]);
    $players = $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_player'])) {
    $player_id = $_POST['player_id'];
    
    $stmt = $pdo->prepare("DELETE FROM players WHERE player_id = ?");
    $stmt->execute([$player_id]);
    
    header('Location: delete_player.php?success=1');
    exit();
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Spieler Löschen</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body{
            background-color: #6e6e58;
            font-family:'Times New Roman', Times, serif, Arial, sans-serif;
        }
        .container {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 5px;
            background-color: #325879;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input {
            padding: 5px;
            width: 200px;
        }

        .search-form {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 5px;
            background-color: #656554;
        }
        .form-group {
            margin: 10px 0;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input {
            padding: 5px;
            width: 200px;
        }
        .search-btn {
            background-color: #845458;
            color: white;
            padding: 10px 20px;
            border: 2px solid #2c114d;
            border-radius: 4px;
            cursor: pointer;
        }
        .search-btn:hover {
            background-color: #53a36d;
        }
        .back-link {
            background-color: #845458;
            color: white;
            padding: 10px 20px;
            border: 2px solid #2c114d;
            border-radius:4px ;
            cursor: pointer;
            text-decoration: none;
        }
        .back-link:hover {
            background-color: #53a36d;
        }
       
        .submit-btn {
            background-color: #845458;
            color: white;
            padding: 10px 20px;
            border: 2px solid #2c114d;
            border-radius: 4px;
            cursor: pointer;
            margin: 15px 0;
        }
        .submit-btn:hover {
            background-color: #53a36d;
        }

    </style>
</head>
<body>
    
    
    <?php if (isset($_GET['success'])): ?>
        <p class="success-message">Spieler wurde erfolgreich gelöscht!</p>
    <?php endif; ?>

    <div class="search-form">
        <h2>Spieler Löschen</h2>
        <form method="POST">
            <div class="form-group">
                <label for="player_id">Spieler ID:</label>
                <input type="number" id="player_id" name="player_id" required>
            </div>
            <div class="form-group">
                <label for="team_id">Team ID:</label>
                <input type="number" id="team_id" name="team_id" required>
            </div>
            <div class="form-group">
                <label for="firstname">Vorname:</label>
                <input type="text" id="firstname" name="firstname" required>
            </div>
            <div class="form-group">
                <label for="lastname">Nachname:</label>
                <input type="text" id="lastname" name="lastname" required>
            </div>
            <div class="form-group">
                <label for="jersey_number">Trikotnummer:</label>
                <input type="number" id="jersey_number" name="jersey_number" required>
            </div>
            <button type="submit" name="search_player" class="search-btn">Spieler suchen</button>
        </form>
        <a href="index.php" class="back-link">Zurück zur Hauptseite</a>
        <form method="post" action="logout.php">
            <button type="submit" class="submit-btn">Logout</button>
        </form>
    </div>

    <!-- Rest of your existing table code remains the same -->
</body>
</html>
