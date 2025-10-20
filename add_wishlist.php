<?php
$conn = new mysqli("localhost", "root", "", "bibliotheque_db");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Active l'affichage des erreurs
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Vérifie que les données ont bien été envoyées
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!empty($_POST['id_livre']) && !empty($_POST['id_lecteur'])) {
        $id_livre = (int) $_POST['id_livre'];
        $id_lecteur = (int) $_POST['id_lecteur'];

        $sql = "INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt)
                VALUES ($id_livre, $id_lecteur, CURDATE())";

        if ($conn->query($sql) === TRUE) {
            echo " Livre ajouté à la liste de lecture.";
        } else {
            echo "Erreur SQL : " . $conn->error;
        }
    } else {
        echo "Paramètres manquants.";
        echo "<pre>";
        print_r($_POST); // Affiche ce qui est reçu
        echo "</pre>";
    }
}
?>


