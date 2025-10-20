<?php
session_start();

/* --------- CONFIG --------- */
$recipient_email = 'votre@domaine.tld'; // <-- change ici
$site_name = 'Mon site';
$subject_prefix = "Formulaire contact - ";
$success_message = "Merci, votre message a été envoyé.";
$error_message = "Une erreur est survenue. Réessayez plus tard.";
/* -------------------------- */

?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Contact — <?=htmlspecialchars($site_name) ?></title>
</head>
<body>
  <div class="card">
    <h2>Contactez-nous</h2>

      <form method="post" action="">
        <label for="name">Nom *</label>
        <input id="name" name="name" type="text" required value="<?= isset($name) ? htmlspecialchars($name) : '' ?>">

        <label for="email">E-mail *</label>
        <input id="email" name="email" type="email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">

        <label for="phone">Téléphone (optionnel)</label>
        <input id="phone" name="phone" type="text" value="<?= isset($phone) ? htmlspecialchars($phone) : '' ?>">

        <label for="message">Message *</label>
        <textarea id="message" name="message" rows="6" required><?= isset($message) ? htmlspecialchars($message) : '' ?></textarea>

        <div class="hp">
          <!-- honeypot : champ caché que seuls les robots remplissent souvent -->
          <label for="website">Site web</label>
          <input id="website" name="website" type="text" autocomplete="off" />
        </div>

        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <button type="submit">Envoyer</button><br>
        <a href="index.php"><button>Retour</button></a>
        <p class="hint">* champs obligatoires</p>
      </form>

  </div>
</body>
<footer>
    <p>Projet Bibliothèque en ligne © 2025</p>
  </footer>
</html>
