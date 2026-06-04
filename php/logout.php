<?php
session_start(); // Sitzung starten, falls noch nicht gestartet
session_unset(); // Alle Sitzungsvariablen löschen
session_destroy(); // Die Sitzung vollständig zerstören

// Optional: Weiterleitung zur Startseite oder Login-Seite nach Logout
header("Location: login.php");
exit();
?>
