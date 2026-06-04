<?php
$host = 'localhost';
$dbname = 'football_management';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connection To Data Base";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
