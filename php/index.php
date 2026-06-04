<?php
session_start();
/*if(!isset($_SESSION['user_id'])) {
    echo "Bitte melden Sie sich zuerst an.";
}
else {
    echo "Willkommen, " . $_SESSION['username'] . "!";
}*/
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>CBM Fußballteam Verwaltung</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color:#456462;
            font-family:'Times New Roman', Times, serif, Arial, sans-serif;
            line-height: 3.0;
            text-align: center;
        }

        .dropdown {
            position: relative;
            display: inline-block;
            width: 180px;
            height: 50px;
            background-color: #161142;
            color: #f0a741;
            border-radius: 15px;

        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #383838;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-radius: 35px;
            
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .dropdown-content a {
            color: #f7f76d;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            border-radius: 35px;
        }

        .dropdown-content a:hover {
            background-color: #52524e;
        }
        .logout-btn{
            background-color: #161142;
            color: #f0a741;
            border-radius: 15px;
            padding: 10px 20px;
            text-decoration: none;
            font-size: 16px;
            cursor: pointer;
            border: none;
            margin-top: 200px;
            margin-left: 10px;
            margin-right: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li class="dropdown">
                <a>Teams</a>
                <div class="dropdown-content">
                    <a href="add_team.php">Add Team</a>
                </div>
            </li>
            <li class="dropdown">
                <a>Spieler</a>
                <div class="dropdown-content">
                    <a href="add_player.php">Spieler Hinzufügen</a>
                    <a href="delete_player.php">Spieler Löschen</a>
                    <a href="update_player.php">Spieler Aktualisieren</a>
                </div>
            </li>
            <li class="dropdown">
                <a>Statistiken</a>
                <div class="dropdown-content">
                    <a href="player_stats.php">Spieler Statiken</a>
                    <a href="add_stats.php">Statiken Hinzufügen</a>
                    <a href="update_stats.php">Statiken Aktualisieren</a>
                </div>
            </li>
        </ul>
    </nav>

    <form  action="logout.php" method="post">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
</body>
</html>
