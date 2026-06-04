<?php
    session_start();
    require_once 'config.php';

    $message = '';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $player_id = $_POST['player_id'];
        $goals = $_POST['goals'];
        $number_of_games = $_POST['number_of_games'];
        $status = $_POST['status'];

        try {
            $stmt = $pdo->prepare("UPDATE performance_stats SET goals = ?, number_of_games = ?, status = ? WHERE player_id = ?");
            $stmt->execute([$goals, $number_of_games, $status, $player_id]);
            $message = "Statiken wurde erfolgreich aktualisiert!";
            header('Location: update_stats.php?success=1');  
            exit();
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }

    // Fetch existing stats if player_id is provided in URL
    if (isset($_GET['player_id'])) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM performance_stats WHERE player_id = ?");
            $stmt->execute([$_GET['player_id']]);
            $stats = $stmt->fetch();
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Statistiken Aktualisieren</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body{
            background-color: #e094d2;
            font-family:'Times New Roman', Times, serif, Arial, sans-serif;
        }
        .container {
            max-width: 500px;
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
        .submit-btn {
            background-color: #77d4f3;
            color: #261a45;
            padding: 10px 15px;
            border: solid 2px;
            border-radius: 4px;
            cursor: pointer;
            margin:15px;
        }
        .submit-btn:hover {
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
        }
        .back-link:hover {
            background-color: #5fb8d5;
        }
        .back-link:link {
            text-decoration: none;
        }

        .message {
            background-color: #291778;
            font-family:'Times New Roman', Times, serif, Arial, sans-serif;
        }
        .error {
            background-color: #291778;
            font-family:'Times New Roman', Times, serif, Arial, sans-serif;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Statistiken Aktualisieren</h2>

        <?php if (isset($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="update_stats.php">
            <div class="form-group">
                <label for="player_id">Spieler ID:</label>
                <input type="number" id="player_id" name="player_id" value="<?php echo isset($stats) ? $stats['player_id'] : ''; ?>" required <?php echo isset($stats) ? 'readonly' : ''; ?>>
            </div>

            <div class="form-group">
                <label for="goals">Tore:</label>
                <input type="number" id="goals" name="goals" value="<?php echo isset($stats) ? $stats['goals'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="number_of_games">Anzahl Spiele:</label>
                <input type="number" id="number_of_games" name="number_of_games" value="<?php echo isset($stats) ? $stats['number_of_games'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="Active" <?php echo (isset($stats) && $stats['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                    <option value="Injured" <?php echo (isset($stats) && $stats['status'] == 'Injured') ? 'selected' : ''; ?>>Injured</option>
                    <option value="Suspended" <?php echo (isset($stats) && $stats['status'] == 'Suspended') ? 'selected' : ''; ?>>Suspended</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">Statistiken Aktualisieren</button>
        </form>
        
        <a href="index.php" class="back-link">Zurück zur Hauptseite</a>
        <form method="post" action="logout.php">
            <button type="submit" class="submit-btn">Logout</button>
        </form>
    </div>
</body>
</html>
