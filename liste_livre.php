<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "bibliotheque_db");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Récupérer tous les livres
$sql = "SELECT * FROM livres ORDER BY titre ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des livres</title>
    <link rel="stylesheet" href="style.css"> <!-- Ton CSS si stylisé -->
</head>
<body>

<header>
  <h1>Tous les livres disponibles</h1>
</header><br><br>

<main class="content">
  <a href="ajouter_livre.php"><button class="btn"> Ajouter un livre</button></a>
  <a href="index.php"><button>Retour</button></a>
  <br><br>

  <?php if ($result->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>Titre</th>
          <th>Auteur</th>
          <th>Maison d'édition</th>
          <th>Exemplaires</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($livre = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($livre['titre']) ?></td>
          <td><?= htmlspecialchars($livre['auteur']) ?></td>
          <td><?= htmlspecialchars($livre['maison_edition']) ?></td>
          <td><?= intval($livre['nombre_exemplaire']) ?></td>
          <td>
            <a href="details.php?id=<?= $livre['id'] ?>"><button class="btn btn-details">Détails</button></a>
            <a href="modifier.php?id=<?= $livre['id'] ?>"><button class="btn btn-edit">Modifier</button></a>
            <a href="supprimer.php?id=<?= $livre['id'] ?>" onclick="return confirm('Supprimer ce livre ?')"><button class="btn btn-delete">Supprimer</button></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>Aucun livre ajouté pour le moment.</p>
  <?php endif; ?>
</main>

<footer>
  <p> Projet Bibliothèque en ligne © 2025</p>
</footer>

</body>
</html>
