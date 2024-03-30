<?php
session_start();
header("Access-Control-Allow-Origin: *");

if (!isset ($_SESSION['login'])) {
    header("Location: /Projet_/Projet-dev-web/login.php"); // redirection
    exit; // arrêt du script
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link rel="stylesheet" href="assets/statEntreprise.css">
    <title>BojoB.fr</title>
    <script src="assets/statEntreprise.js" defer></script>
</head>

<body>
    <header>
        <nav>
            <a href="#" class="home pc"><img src="images/home.png" class="menu-button" alt="Home"></a>

            <a href="#" class="home phone" onclick="toggleMenu()"><img src="images/menu.png" class="menu-button"
                    alt="Home"></a>
            <img src="images/logo.png" alt="logo" class="logo phone">

            <a href="/Projet_/Projet-dev-web/entreprise.php" class="pc">Trouver une entreprise</a>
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
            <h2>Statistiques des Entreprises.</h2>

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
                        echo '<a href="/Projet_/Projet-dev-web/logout.php">Se déconnecter</a>';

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



    <main>

        <!-- diagramme baton -->
        
        <div class="simple-bar-chart">

            <div class="item" style="--clr: #5EB344; --val: 80">
                <div class="label">Label 1</div>
                <div class="value">80%</div>
            </div>

            <div class="item" style="--clr: #FCB72A; --val: 50">
                <div class="label">Label 2</div>
                <div class="value">50%</div>
            </div>

            <div class="item" style="--clr: #F8821A; --val: 100">
                <div class="label">Label 3</div>
                <div class="value">100%</div>
            </div>

            <div class="item" style="--clr: #E0393E; --val: 15">
                <div class="label">Label 4</div>
                <div class="value">15%</div>
            </div>

            <div class="item" style="--clr: #963D97; --val: 1">
                <div class="label">Label 5</div>
                <div class="value">1%</div>
            </div>

            <div class="item" style="--clr: #069CDB; --val: 90">
                <div class="label">Label 6</div>
                <div class="value">90%</div>
            </div>
        </div> 

        <!-- fin diagramme baton -->

        <!-- diagramme circulaire -->

        <!-- fin diagramme circulaire -->


    </main>



    <footer>
        <p><a href="">Réseaux</a> - <a href="">Contact</a> - <a href="">Mentions légales</a><a></p>
        <p class="smalltxt">
            JubiJob co. ©2024 Tout droits réservés
        </p>
    </footer>
</body>

</html>