<?php
session_start();
require_once 'config.php';
//require_once 'auth_check.php';

//checkAuth();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $team_name = $_POST['team_name'];
    $founded_date = $_POST['founded_date'];
    $league = $_POST['league'];

    try {
        $stmt = $pdo->prepare("INSERT INTO teams (team_name, founded_date, league) VALUES (?, ?, ?)");
        $stmt->execute([$team_name, $founded_date, $league]);
        header('Location: index.php?success=1');
        exit();
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<style>
    body{
        background-color: #9fb0cf;
        font-family:'Times New Roman', Times, serif, Arial, sans-serif;
    }
        .container {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 5px;
            background-color: #b0c5eb;
            color:#7f3ef7;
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
        .submit-btn {
            background-color: #f73e9e;
            color: white;
            padding: 10px 15px;
            border: 2px solid #2c114d;
            border-radius: 4px;
            cursor: pointer;
            margin: 15px;
        }
        .submit-btn:hover {
            background-color: #7c66e8;
        }
        .back-link {
            background-color: #f73e9e;
            color: white;
            padding: 10px 15px;
            border: 2px solid #2c114d;
            border-radius: 4px;
            cursor: pointer;
            margin: 15px;
            text-decoration: none;
        }
        .back-link:hover {
            background-color: #7c66e8;
        }
        
        .message {
            color: green;
            margin-bottom: 10px;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
<head>
    <meta charset="UTF-8">
    <title>Team Hinzufügen</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Neues Team Hinzufügen</h2>
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="add_team.php">
            <div class="form-group">
                <label for="team_name">Team Name:</label>
                <input type="text" id="team_name" name="team_name" required>
            </div>

            <div class="form-group">
                <label for="founded_date">Gründungsdatum:</label>
                <input type="date" id="founded_date" name="founded_date" required>
            </div>

            <div class="form-group">
                <label for="league">Liga:</label> 
                <!-- in ghesmat jadid ezafe shod b jaye iput paieni k auskommentar shode -->
                <select name="position" required>
                    <option value="">Liga auswählen</option>
                    <option value="Bundesliga">Bundesliga</option>
                    <option value="Bundesliga_2">2.Bundesliga</option>
                    <option value="liga_3">3.liga</option>
                    <option value="Regionalliga">Regionalliga</option>
                    <option value="Oberliga">Oberliga</option>
                    <option value="Landesliga">Landesliga</option>
                </select>
          <!-- <input type="text" id="league" name="league" required> -->
            </div>

            <button type="submit" class="submit-btn">Team Hinzufügen</button>
        </form>
        <a href="index.php" class="back-link">Zurück zur Hauptseite</a>
        <form method="post" action="logout.php">
            <button type="submit" class="submit-btn">Logout</button>
        </form>
    </div>
</body>
</html>
