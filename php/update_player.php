<?php
require_once 'config.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $player_id = $_POST['player_id'];
    
    $stmt = $pdo->prepare("SELECT * FROM players WHERE player_id = ?");
    $stmt->execute([$player_id]);
    $player = $stmt->fetch();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    if (isset($_POST['confirm']) && $_POST['confirm'] == 'yes') {
        $stmt = $pdo->prepare("UPDATE players SET team_id = ?, firstname = ?, lastname = ?, position = ?, jersey_number = ?, birthdate = ? WHERE player_id = ?");
        
        $stmt->execute([
            $_POST['team_id'],
            $_POST['firstname'],
            $_POST['lastname'],
            $_POST['position'],
            $_POST['jersey_number'],
            $_POST['birthdate'],
            $_POST['player_id']
        ]);
        
        $message = "Spieler wurde erfolgreich aktualisiert!";
    }
}
?>

<!DOCTYPE html>
<html lang="de">
    <style>
        body {
            background-color:#325879;
            font-family:'Times New Roman', Times, serif, Arial, sans-serif;
        }
        .form-container{
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 5px;
            background-color: #41648c;
            
        }

        label{
            color: white;
            display: block;
            margin-bottom: 5px;
            background-color: #e866cc;
            border-radius: 15px;
            text-align: center;
            height: 30px;
            width: 100%;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 20px;
            background-color: #325879;
            color: white;
            border-radius: 15px;
            border: 2px solid white;
        }
        .submit-btn {
            background-color: #325879;
            color: white;
            padding: 10px 15px;
            border: 2px solid #2c114d;
            cursor: pointer;
            border-radius: 4px;
            margin:15px;
        }
        .submit-btn:hover {
            background-color: #e866cc;
        }
        a {
            display: auto;
            margin-bottom: 5px;
            color: white;
            background-color: #325879;
            padding: 10px 15px;
            border: 2px solid #2c114d;
            border-radius: 4px;
        }
        a:hover {
            background-color: #e866cc;
        }
        a:link {
            text-decoration: none;
        }
        .message {
            color: white;
            margin-bottom: 10px;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
<head>
    <meta charset="UTF-8">
    <title>Spieler Aktualisieren</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <div class="form-container">
        <h2>Spieler Aktualisieren</h2>
        <!-- Search Form -->
        <form method="POST" action="" class="form-container">
            <label>Spieler ID eingeben:</label>
            <input type="number" name="player_id" required>
            <input type="submit" name="search" value="Suchen">
        </form>
    </div>
    <?php if (isset($player) && $player): ?>
        <form method="POST" action=""  class="form-container" onsubmit="return confirm('Möchten Sie die Daten wirklich ändern?');">
            <input type="hidden" name="player_id" value="<?php echo $player['player_id']; ?>">
            
            <label>Team ID:</label>
            <input type="number" name="team_id" value="<?php echo $player['team_id']; ?>" required><br>
            
            <label>Vorname:</label>
            <input type="text" name="firstname" value="<?php echo $player['firstname']; ?>" required><br>
            
            <label>Nachname:</label>
            <input type="text" name="lastname" value="<?php echo $player['lastname']; ?>" required><br>
            
            <label>Position:</label>
            <input type="text" name="position" value="<?php echo $player['position']; ?>" required><br>
            
            <label>Trikotnummer:</label>
            <input type="number" name="jersey_number" value="<?php echo $player['jersey_number']; ?>" required><br>
            
            <label>Geburtsdatum:</label>
            <input type="date" name="birthdate" value="<?php echo $player['birthdate']; ?>" required><br>
            
            <input type="hidden" name="confirm" value="yes">
            <input type="submit" name="update" value="Aktualisieren">
        </form>
    <?php endif; ?>

    <?php if ($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <a href="index.php">Zurück zur Hauptseite</a>
    <form method="post" action="logout.php">
            <button type="submit" class="submit-btn">Logout</button>
        </form>
</body>
</html>
