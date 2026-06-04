<?php
session_start();
require_once 'config.php';
//require_once 'auth_check.php';

//checkAuth();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $player_id = $_POST['player_id'];
    $goals = $_POST['goals'];
    $number_of_games = $_POST['number_of_games'];
    $status = $_POST['status'];

    try {
        $stmt = $pdo->prepare("INSERT INTO performance_stats (player_id, goals, number_of_games, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$player_id, $goals, $number_of_games, $status]);
        header('Location: index.php?success=1');
        exit();
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Statistiken Hinzufügen</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body{
            background-color: #e094d2;
            font-family:'Times New Roman', Times, serif, Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5a9e7;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            color: #352369;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5a9e7;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            color: #352369;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #77d4f3;
            color: #261a45;
            padding: 10px 15px;
            border: solid 2px;
            border-radius: 4px;
            cursor: pointer;
            margin: 15px;
        }
        button:hover {
            background-color: #5fb8d5;
        }
        .back-link {
            background-color: #77d4f3;
            color: #261a45;
            padding: 10px 15px;
            border: solid 2px;
            border-radius: 4px;
            cursor: pointer;
            margin:15px;
            text-decoration: none;
        }
        .back-link:hover {
            background-color: #5fb8d5;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <h2>Neue Statistiken Hinzufügen</h2>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="add_stats.php">
            <div class="form-group">
                <label for="player_id">Spieler ID:</label>
                <input type="number" id="player_id" name="player_id" required>
            </div>

            <div class="form-group">
                <label for="goals">Tore:</label>
                <input type="number" id="goals" name="goals" required>
            </div>

            <div class="form-group">
                <label for="number_of_games">Anzahl Spiele:</label>
                <input type="number" id="number_of_games" name="number_of_games" required>
            </div>

            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="Active">Active</option>
                    <option value="Injured">Injured</option>
                    <option value="Suspended">Suspended</option>
                </select>
            </div>

            <button type="submit">Statistiken Speichern</button>
        </form>
        
        <a href="index.php" class="back-link">Zurück zur Hauptseite</a>
        <form method="post" action="logout.php">
            <button type="submit" class="submit-btn">Logout</button>
        </form>
    </div>
</body>
</html>
