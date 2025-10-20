<?php
require_once "db.php";

if (!isset($_GET['lecteur'])) {
    die("Lecteur non spécifié.");
}

$id_lecteur = intval($_GET['lecteur']);

// Requête pour obtenir les livres de la liste de lecture
$sql = "SELECT l.*, ll.date_emprunt, ll.date_retour
        FROM liste_lecture ll
        JOIN livres l ON ll.id_livre = l.id
        WHERE ll.id_lecteur = $id_lecteur";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ma liste de lecture</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Liste de lecture de l’utilisateur <?= $id_lecteur ?></h2>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Date emprunt</th>
                    <th>Date retour</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['titre']) ?></td>
                        <td><?= htmlspecialchars($row['auteur']) ?></td>
                        <td><?= htmlspecialchars($row['date_emprunt']) ?></td>
                        <td><?= htmlspecialchars($row['date_retour'] ?? '') ?></td>
                        <td>
                            <form action="supprime_wishlist.php" method="post" style="display:inline;">
                                <input type="hidden" name="id_liste" value="<?= $row['id'] ?>">
                                <input type="hidden" name="id_lecteur" value="<?= $id_lecteur ?>">
                                <button type="submit">Retirer</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucun livre dans la liste de lecture.</p>
    <?php endif; ?>

    <p><a href="index.php"> Retour à l’accueil</a></p>
</body>
</html>
