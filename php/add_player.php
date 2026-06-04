<?php
require_once 'config.php';

// Fetch teams for dropdown
$stmt = $pdo->query("SELECT team_id, team_name FROM teams");
$teams = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $team_id = $_POST['team_id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $position = $_POST['position'];
    $jersey_number = $_POST['jersey_number'];
    $birthdate = $_POST['birthdate'];

    try {
        $stmt = $pdo->prepare("INSERT INTO players (team_id, firstname, lastname, position, jersey_number, birthdate) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$team_id, $firstname, $lastname, $position, $jersey_number, $birthdate]);
        $message = "Spieler erfolgreich hinzugefügt!";
    } catch(PDOException $e) {
        $error = "Fehler beim Hinzufügen: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Spieler Hinzufügen</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body{
            background-color: #30a8b8;
            font-family:'Times New Roman', Times, serif, Arial, sans-serif;
        }

        .form-container {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 5px;
            background-color: #3ab9c9;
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
            margin-bottom: 10px;
            padding-right: 1px;
            border-radius: 4px;
        }

        .submit-btn{
            background-color: #523ac9;
            color: white;
            padding: 10px 15px;
            border: solid 2px #2c114d;
            border-radius: 4px;
            cursor: pointer;
            margin: 15px;
        }
        .submit-btn:hover {
            background-color: #7c66e8;
        }

        .logout-btn { 
            background-color: #523ac9;
            color: white;
            padding: 10px 15px;
            border: solid 2px #2c114d;
            border-radius: 4px;
            cursor: pointer;
            grid-area: auto;
            margin: 15px;
        }
        .logout-btn:hover {
            background-color: #7c66e8;
        }

        .back-link {
            background-color: #523ac9;
            color: white;
            padding: 10px 15px;
            border: 2px solid #2c114d;
            border-radius: 4px;
            cursor: pointer;
            margin:15px;
            text-decoration: none;
        }
        .back-link:hover {
            background-color: #7c66e8;
        }
        
        .message {
            color: white;
            margin-bottom: 10px;
            font-size: 30px;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Neuen Spieler Hinzufügen</h2>
        
        <?php if (isset($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="team_id">Team:</label>
                <select name="team_id" required>
                    <option value="">Team auswählen</option>
                    <?php foreach ($teams as $team): ?>
                        <option value="<?php echo $team['team_id']; ?>">
                            <?php echo htmlspecialchars($team['team_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="firstname">Vorname:</label>
                <input type="text" name="firstname" required>
            </div>

            <div class="form-group">
                <label for="lastname">Nachname:</label>
                <input type="text" name="lastname" required>
            </div>

            <div class="form-group">
                <label for="position">Position:</label>
                <select name="position" required>
                    <option value="">Position auswählen</option>
                    <option value="Torwart">Torwart</option>
                    <option value="Verteidiger">Verteidiger</option>
                    <option value="Mittelfeld">Mittelfeld</option>
                    <option value="Stürmer">Stürmer</option>
                </select>
            </div>

            <div class="form-group">
                <label for="jersey_number">Trikotnummer:</label>
                <input type="number" name="jersey_number" min="1" max="99" required>
            </div>

            <div class="form-group">
                <label for="birthdate">Geburtsdatum:</label>
                <input type="date" name="birthdate" required>
            </div>

            <button type="submit" class="submit-btn">Spieler Hinzufügen</button>
        </form>
        <a href="index.php" class="back-link">Zurück zur Hauptseite</a>
        <form  action="logout.php" method="post">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</body>
</html>
