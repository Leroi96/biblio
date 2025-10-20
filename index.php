<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bibliothèque en ligne – Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">
            <img src="Colorful.png" alt="logo"><a href="index.php"></a>
        </div>
        <nav>
  <ul>
    
    <li><a href="#">Accueil</a></li>
    <li><a href="liste_livre.php">Liste des livres</a></li>
    <li><a href="liste_lecture.php">Liste de lecture</a></li>
    <li><a href="ajouter_livre.php">Ajouter un livre</a></li>
    <li><a href="contact.php">Contact</a></li>
    <button><a href="login.php">Se connecter</a></button>
    <a class="logout" href="logout.php">Déconnexion</a></h2>
  </ul>
</nav>   
    </header>


    <main class="home-container">
    <h2>Bienvenue sur la bibliothèque en ligne</h2>
    <p>Découvrez, gérez et explorez une collection variée de livres. Utilisez la barre de recherche ci-dessous pour trouver un livre par son titre ou son auteur.</p>

    <div class="home-search">
        <form action="resultas.php" method="get">
            <input type="text" name="query" placeholder="Rechercher un livre..." required>
            <button type="submit">Rechercher</button>
        </form>
    </div>
</main>
    <footer>
        <p>Projet Bibliothèque en ligne © 2025</p>
    </footer>

</body>
</html>
