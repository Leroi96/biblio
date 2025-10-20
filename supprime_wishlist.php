<?php
require_once "db.php";

if (!isset($_POST['id_liste']) || !isset($_POST['id_lecteur'])) {
    die("Paramètres manquants.");
}

$id_liste = intval($_POST['id_liste']);
$id_lecteur = intval($_POST['id_lecteur']);

$sql = "DELETE FROM liste_lecture WHERE id = $id_liste";

if ($conn->query($sql) === TRUE) {
    header("Location: wishlist.php?lecteur=$id_lecteur");
    exit;
} else {
    echo "Erreur : " . $conn->error;
}
?>
