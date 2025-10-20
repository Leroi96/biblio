<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "bibliotheque_db");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$message = "";
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Supprimer le livre avec cet ID
    $sql = "DELETE FROM livres WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        $message = "Livre supprimé avec succès.";
    } else {
        $message = "Erreur lors de la suppression : " . $conn->error;
    }
} else {
    $message = "ID du livre invalide.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Suppression d'un livre</title>
  <meta http-equiv="refresh" content="3;url=liste_livres.php"> <!-- Redirection automatique -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>Livre supprimé avec succès</h1>
</header>
<a href="index.php"><button>Retour</button></a>

<footer>
  <p>Projet Bibliothèque en ligne © 2025</p>
</footer>

</body>
</html>
