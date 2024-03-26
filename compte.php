<?php
session_start();

header("Access-Control-Allow-Origin: *");

if (!isset ($_SESSION['login'])) {
    header("Location: http://localhost/Projet_/Projet-dev-web/login.php"); // redirection
    exit; // arrêt du script
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link rel="stylesheet" href="assets/style.css">
    <title>BojoB.fr</title>
    <script src="assets/entreprise.js" defer></script>
</head>

<body>
    <header>
        <nav>
            <a href="#" class="home pc"><img src="images/home.png" class="menu-button" alt="Home"></a>

            <a href="#" class="home phone" onclick="toggleMenu()"><img src="images/menu.png" class="menu-button"
                    alt="Home"></a>
            <img src="images/logo.png" alt="logo" class="logo phone">

            <a href="http://localhost/Projet_/Projet-dev-web/entreprise.php" class="pc">Trouver une entreprise</a>
            <span><a href="#" class="pc">Trouver un job</a></span>
            <a href="#" class="pc">Gérer un profil</a>
            <a href="#" class="pc">Offres enregistrés</a>
            <a href="#" id="open-popup"><img id="tet" src="images/settings.png" alt="Settings"
                    class="rotating-image settings-button"></a>
        </nav>

        <div class="menu phone" id="menu">
            <a href="#">🔎Entreprise</a>
            <a href="#">🔎Job</a>
            <a href="#">🔎Profil</a>
            <a href="#">💾Offres</a>
        </div>

        <section class="header">
            <h1>Accueil</h1>
            <h2>Bonjour et bienvenue sur notre site</h2>
            <p>Ici vous pourrez chercher une entreprise, chercher des offres de stages, rechercher et créer un compte ou
                encore mettre en favori les offres de stages qui vous auront intéresser pour pouvoir ensuite les mettres
                en favori afin de postuler par la suite.</p>
        </section>


        <!-- debut du test -->



        <div class="popup" id="popup">
            <div class="popup__inner">
                <header class="popup__header">
                    <kbd>esc</kbd><a href="#" id="popup__close" class="popup__close"></a>
                </header>
                <section>
                    <h2 class="profile__name">test</h2>

                    <?php

                    if (isset ($_SESSION['login'])) {
                        // Utilisateur connecté
                       
                        $utilisateur = $_SESSION["login"];
                        echo "<p>Bienvenue, $utilisateur !</p>";
                        echo '<a href="http://localhost/Projet_/Projet-dev-web/logout.php">Se déconnecter</a>';
                        
                    } else {
                        // Utilisateur non connecté
                        //echo "<p>Vous n'êtes pas connecté.</p>";
                        //echo '<a href="connexion.php">Se connecter</a>';
                        //header("Location: http://localhost/Projet_/Projet-dev-web/login.php");
                    }
                    ?>

                </section>
            </div><!-- /popup__inner -->
        </div><!-- /popup -->

        <!-- fin du test -->

    </header>

    </article>

    <main>
        <article class="article-accueil">
            <header class="article-title"> Top 3 Entreprise </header>



            <div class="article-content">
                <div class="article-logo"> </div>
                <div class="article-nom-entreprise" id="nom-entreprise1"> feur</div>

                <div id="stars1" class="article-ajust-star"></div>
            </div>

            <div class="article-content">
                <div class="article-logo"> </div>
                <div class="article-nom-entreprise" id="nom-entreprise2"> feur</div>

                <div id="stars2" class="article-ajust-star"></div>
            </div>

            <div class="article-content">
                <div class="article-logo"> </div>
                <div class="article-nom-entreprise" id="nom-entreprise3"> feur</div>

                <div id="stars3" class="article-ajust-star"></div>
            </div>
        </article>


        <article class="article-accueil">
            <header class="article-title"> Top 3 Offres </header>

            <div class="article-content">
                <section>
                    <header class="article-offre">
                        <h4 id="nom-offre1">Intitulé</h4>
                    </header>
                    <p class="article-text" id="entreprise1">Nom de l'entreprise</p>
                </section>
            </div>

            <div class="article-content">
                <section>
                    <header class="article-offre">
                        <h4 id="nom-offre2">Intitulé</h4>
                    </header>
                    <p class="article-text" id="entreprise2">Nom de l'entreprise</p>
                </section>
            </div>

            <div class="article-content">
                <section>
                    <header class="article-offre">
                        <h4 id="nom-offre3">Intitulé</h4>
                    </header>
                    <p class="article-text" id="entreprise3">Nom de l'entreprise</p>
                </section>
            </div>
        </article>
    </main>




    <footer>
        <p><a href="">Réseaux</a> - <a href="">Contact</a> - <a href="">Mentions légales</a><a></p>
        <p class="smalltxt">
            JubiJob co. ©2024 Tout droits réservés
        </p>
    </footer>
</body>

</html>