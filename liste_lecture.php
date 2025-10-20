<?php
require 'config.php';

if (!isset($_SESSION['id_lecteur'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query("SELECT id, email FROM lecteurs ORDER BY id DESC");
$lecteurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>Liste des lecteurs</title>
</head>
<body>
<h2>Bienvenue, <?= htmlspecialchars($_SESSION['email_lecteur']) ?>
<h3>Liste des lecteurs inscrits</h3>
<table>
<tr><th>ID</th><th>Email</th></tr>
<?php foreach($lecteurs as $l): ?>
<tr>
    <td><?= $l['id'] ?></td>
    <td><?= htmlspecialchars($l['email']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
