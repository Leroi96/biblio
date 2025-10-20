<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "bibliotheque_db");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et sécurisation des données du formulaire
    $titre = $conn->real_escape_string(trim($_POST['titre']));
    $auteur = $conn->real_escape_string(trim($_POST['auteur']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $maison_edition = $conn->real_escape_string(trim($_POST['maison_edition']));
    $nombre_exemplaire = intval($_POST['nombre_exemplaire']);

    // Validation simple
    if (empty($titre) || empty($auteur)) {
        $message = "Le titre et l'auteur sont obligatoires.";
    } else {
        // Requête d'insertion
        $sql = "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire)
                VALUES ('$titre', '$auteur', '$description', '$maison_edition', $nombre_exemplaire)";

        if ($conn->query($sql) === TRUE) {
            $message = "Livre ajouté avec succès !";
        } else {
            $message = "Erreur lors de l'ajout du livre : " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un livre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Ajouter un nouveau livre</h1>

<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post" action="ajouter_livre.php">
    <label for="titre">Titre :</label><br>
    <input type="text" id="titre" name="titre" required><br><br>

    <label for="auteur">Auteur :</label><br>
    <input type="text" id="auteur" name="auteur" required><br><br>

    <label for="description">Description :</label><br>
    <textarea id="description" name="description" rows="4"></textarea><br><br>

    <label for="maison_edition">Maison d'édition :</label><br>
    <input type="text" id="maison_edition" name="maison_edition"><br><br>

    <label for="nombre_exemplaire">Nombre d'exemplaires :</label><br>
    <input type="number" id="nombre_exemplaire" name="nombre_exemplaire" value="1" min="1"><br><br>

    <button type="submit">Ajouter le livre</button>
    <a href="index.php"><button>Retour</button></a>
</form>



<footer>
    <p>Projet Bibliothèque en ligne © 2025</p>
</footer>
</body>
</html>
