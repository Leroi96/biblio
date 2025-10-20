<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "bibliotheque_db");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$message = '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Vérifier si un ID valide est fourni
if ($id <= 0) {
    die("ID de livre invalide.");
}

// Récupérer les informations du livre depuis la base
$sql = "SELECT * FROM livres WHERE id = $id";
$result = $conn->query($sql);

// Vérifier si le livre existe
if ($result->num_rows == 0) {
    die("Livre non trouvé.");
}

$livre = $result->fetch_assoc();

// Traitement du formulaire après soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $titre = $conn->real_escape_string(trim($_POST['titre']));
    $auteur = $conn->real_escape_string(trim($_POST['auteur']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $maison_edition = $conn->real_escape_string(trim($_POST['maison_edition']));
    $nombre_exemplaire = intval($_POST['nombre_exemplaire']);

    // Validation de base
    if (empty($titre) || empty($auteur)) {
        $message = "❗ Le titre et l’auteur sont obligatoires.";
    } else {
        // Mise à jour dans la base
        $update = "UPDATE livres SET 
            titre = '$titre',
            auteur = '$auteur',
            description = '$description',
            maison_edition = '$maison_edition',
            nombre_exemplaire = $nombre_exemplaire
            WHERE id = $id";

        if ($conn->query($update) === TRUE) {
            $message = "Livre modifié avec succès.";
            // Mettre à jour les valeurs affichées dans le formulaire
            $livre['titre'] = $titre;
            $livre['auteur'] = $auteur;
            $livre['description'] = $description;
            $livre['maison_edition'] = $maison_edition;
            $livre['nombre_exemplaire'] = $nombre_exemplaire;
        } else {
            $message = "Erreur SQL : " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un livre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Modifier un livre</h1>
</header>

<main class="content">

<?php if ($message): ?>
    <p><strong><?= htmlspecialchars($message) ?></strong></p>
<?php endif; ?>

<form method="post" action="">
    <label for="titre">Titre :</label><br>
    <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($livre['titre']) ?>" required><br><br>

    <label for="auteur">Auteur :</label><br>
    <input type="text" name="auteur" id="auteur" value="<?= htmlspecialchars($livre['auteur']) ?>" required><br><br>

    <label for="description">Description :</label><br>
    <textarea name="description" id="description" rows="4"><?= htmlspecialchars($livre['description']) ?></textarea><br><br>

    <label for="maison_edition">Maison d'édition :</label><br>
    <input type="text" name="maison_edition" id="maison_edition" value="<?= htmlspecialchars($livre['maison_edition']) ?>"><br><br>

    <label for="nombre_exemplaire">Nombre d'exemplaires :</label><br>
    <input type="number" name="nombre_exemplaire" id="nombre_exemplaire" value="<?= htmlspecialchars($livre['nombre_exemplaire']) ?>" min="1"><br><br>

    <button type="submit">Enregistrer les modifications</button>
    <a href="liste_livre.php"><button type="button">Retour à la liste</button></a>
</form>

</main>

<footer>
    <p>Projet Bibliothèque en ligne © 2025</p>
</footer>

</body>
</html>
