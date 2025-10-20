<?php
require 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM lecteurs WHERE email = ?");
    $stmt->execute([$email]);
    $lecteur = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($lecteur && password_verify($mot_de_passe, $lecteur['mot_de_passe'])) {
        $_SESSION['id_lecteur'] = $lecteur['id'];
        $_SESSION['email_lecteur'] = $lecteur['email'];
        header('Location: index.php');
        exit;
    } else {
        $message = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>Connexion lecteur</title>
<form method="POST">
    <h2>Se connecter</h2>
    <input type="email" name="email" placeholder="Adresse e-mail" required>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
    <p class="message"><?= htmlspecialchars($message) ?></p>
    <p><a href="register.php">Créer un compte</a></p>
</form>
</body>
</html>
