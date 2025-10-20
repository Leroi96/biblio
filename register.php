<?php
require 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    if ($email && $mot_de_passe) {
        $verif = $pdo->prepare("SELECT id FROM lecteurs WHERE email = ?");
        $verif->execute([$email]);

        if ($verif->rowCount() > 0) {
            $message = "Cet e-mail est déjà utilisé.";
        } else {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO lecteurs (email, mot_de_passe) VALUES (?, ?)");
            $stmt->execute([$email, $hash]);
            $message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
        }
    } else {
        $message = "Tous les champs sont obligatoires.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>Inscription lecteur</title>
</head>
<body>
<form method="POST">
    <h2>Créer un compte lecteur</h2>
    <input type="email" name="email" placeholder="Adresse e-mail" required>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
    <button type="submit">S’inscrire</button>
    <p class="message"><?= htmlspecialchars($message) ?></p>
    <p><a href="login.php">Déjà inscrit ? Se connecter</a></p>
</form>
</body>
</html>
