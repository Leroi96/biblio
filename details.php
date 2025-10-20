<?php
require_once "db.php";

if (!isset($_GET['id'])) {
    die("Livre non spécifié.");
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM livres WHERE id = $id";
$result = $conn->query($sql);
if (!$result || $result->num_rows !== 1) {
    die("Livre non trouvé.");
}

$livre = $result->fetch_assoc();

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du livre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2><?= htmlspecialchars($livre['titre']) ?></h2>
    <p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?></p>
    <p><strong>Maison d’édition :</strong> <?= htmlspecialchars($livre['maison_edition']) ?></p>
    <p><strong>Exemplaires disponibles :</strong> <?= htmlspecialchars($livre['nombre_exemplaire']) ?></p>
    <p><strong>Description :</strong></p>
    <p><?= nl2br(htmlspecialchars($livre['description'])) ?></p>

    <!-- Lien pour ajouter à la liste de lecture -->
    <form action="add_wishlist.php" method="post">
        <input type="hidden" name="id_livre" value="<?= $livre['id'] ?>">
        <!-- Hypothèse : on a l'ID du lecteur connecté. Ici, on suppose lecteur 1 pour l’exemple -->
        <input type="hidden" name="id_lecteur" value="1">
        <button type="submit">Ajouter à la liste de lecture</button>
    </form>

    <p><a href="resultas.php?q=">← Retour aux résultats</a></p>
    <footer>
        <p>Projet Bibliothèque en ligne © 2025</p>
    </footer>
</body>
</html>
