<?php
session_start();
require_once 'config.php';
require_once 'auth_check.php';

//checkAuth();

$stats = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $player_id = $_POST['player_id'];

    try {
        $stmt = $pdo->prepare("
            SELECT ps.stat_id, ps.player_id, ps.goals, ps.number_of_games, ps.status, p.firstname, p.lastname
            FROM performance_stats ps
            Inner JOIN players p ON ps.player_id = p.player_id
            WHERE p.firstname LIKE ? AND p.lastname LIKE ? AND ps.player_id = ?
        ");
        $stmt->execute(["%$firstname%", "%$lastname%", $player_id]);
        $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = "Fehler bei der Datenbankabfrage: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <title>Spieler Statistiken</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body{
            background-color: #d17b7b;
            font-family:'Times New Roman', Times, serif, Arial, sans-serif;
        }
        .container {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 5px;
            background-color:#f77979;
            color:#2d0f6e;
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
        }
        .submit-btn{
            background-color: #7c66e8;
            color: white;
            padding: 10px 15px;
            border: solid 2px #2c114d;
            border-radius: 4px;
            cursor: pointer;
            margin:15px 0px;
        }
        .submit-btn:hover {
            background-color: #523ac9;
        }
        .back-link {
            background-color: #7c66e8;
            color: white;
            padding: 10px 15px;
            border: solid 2px #2c114d;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            
        }
        .back-link:hover {
            background-color: #523ac9;
        }

        .message {
            color: green;
            margin-bottom: 10px;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #77d4f3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Spieler Statistiken Suchen</h2>
        
        <form method="POST" action="player_stats.php">
            <div class="form-group">
                <label for="firstname">Vorname:</label>
                <input type="text" id="firstname" name="firstname" required>
            </div>

            <div class="form-group">
                <label for="lastname">Nachname:</label>
                <input type="text" id="lastname" name="lastname" required>
            </div>

            <div class="form-group">
                <label for="player_id">Spieler ID:</label>
                <input type="number" id="player_id" name="player_id" required>
            </div>

            <button type="submit" class="submit-btn">Statistiken Anzeigen</button>
        </form>

        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($stats): ?>
            <table>
                <thead>
                    <tr>
                        <th>Stat ID</th>
                        <th>Spieler ID</th>
                        <th>Vorname</th>
                        <th>Nachname</th>
                        <th>Tore</th>
                        <th>Anzahl Spiele</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stats as $stat): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($stat['stat_id']); ?></td>
                            <td><?php echo htmlspecialchars($stat['player_id']); ?></td>
                            <td><?php echo htmlspecialchars($stat['firstname']); ?></td>
                            <td><?php echo htmlspecialchars($stat['lastname']); ?></td>
                            <td><?php echo htmlspecialchars($stat['goals']); ?></td>
                            <td><?php echo htmlspecialchars($stat['number_of_games']); ?></td>
                            <td><?php echo htmlspecialchars($stat['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <a href="index.php" class="back-link">Zurück zur Hauptseite</a>

        <form method="post" action="logout.php">
            <button type="submit" class="submit-btn">Logout</button>
        </form>
    </div>
</body>
</html>
