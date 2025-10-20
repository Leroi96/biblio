<?php
$host = "localhost";
$user = "root";
$password = "";  // ou le mot de passe que tu utilises
$dbname = "bibliothequeç_db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données: " . $conn->connect_error);
}

// Pour forcer l'encodage en UTF-8 (si nécessaire)
$conn->set_charset("utf8");
?>
