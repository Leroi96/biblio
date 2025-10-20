<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "bibliotheque_db");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupération du mot-clé depuis l'URL
$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$livres = [];

if (!empty($query)) {
    // Sécurisation de la requête
    $query_safe = $conn->real_escape_string($query);

    // Requête SQL insensible à la casse pour titre ou auteur
    $sql = "SELECT * FROM livres 
            WHERE LOWER(titre) LIKE LOWER('%$query_safe%') 
               OR LOWER(auteur) LIKE LOWER('%$query_safe%')";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $livres[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats de recherche</title>
    <link rel="stylesheet" href="style.css"> <!-- Ton fichier CSS global -->
</head>
<body>

<header>
    <h1>Résultats de la recherche</h1>
</header>

<main class="content">

<?php if (!empty($query)): ?>
    <p>Résultats pour: <strong><?= htmlspecialchars($query) ?></strong></p>
<?php endif; ?>

<?php if (count($livres) > 0): ?>
    <ul class="result-list">
        <?php foreach ($livres as $livre): ?>
            <li class="livre-item">
                <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                <p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?></p>
                <p><strong>Description :</strong> <?= nl2br(htmlspecialchars($livre['description'])) ?></p>
                <a href="details.php?id=<?= $livre['id'] ?>">
                    <button class="btn btn-details">Voir les détails</button>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucun livre trouvé pour: <strong><?= htmlspecialchars($query) ?></strong></p>
<?php endif; ?>

</main>
</body>

<footer>
    <p>Projet Bibliothèque en ligne © 2025</p>
</footer>
</html>
