<?php
session_start();

header("Access-Control-Allow-Origin: *");
//var_dump($_SESSION);
//session_destroy();
if (!isset ($_SESSION['login'])) {
    header("Location: /login"); // redirection
    exit; // arrêt du script
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/styleEntreprise.css">
    <title>BojoB.fr</title>
    <script src="/assets/javascript.js" defer></script>
</head>

<body>
    <header>
        <nav>
            <a href="#" class="home pc tablette"><img src="/images/home.png" class="menu-button" alt="Home"></a>

            <a href="#" class="home phone" onclick="toggleMenu()"><img src="/images/menu.png" class="menu-button"
                    alt="Home"></a>
            <img src="/images/logo.png" alt="logo" class="logo phone">

            <a href="/" class="pc actif">Trouver une entreprise</a>
            <a href="#" class="pc ">Trouver un job</a>
            <a href="#" class="pc">Gérer un profil</a>
            <a href="#" class="pc">Offres enregistrés</a>

            <a href="/" class="tablette">🔎 Entreprise</a>
            <a href="#" class="tablette">🔎 Job</a>
            <a href="#" class="tablette">🔎 Profil</a>
            <a href="#" class="tablette">💾 Offres</a>

            <a href="#"><img src="/images/gear.png" alt="Settings" class="rotating-image settings-button"></a>
        </nav>

        <?= $content ?>

        <footer>
            <p><a href="">Réseaux</a> - <a href="">Contact</a> - <a href="">Mentions légales</a><a></p>
            <p class="smalltxt">
                Bojob co. ©2024 Tout droits réservés
            </p>
        </footer>
</body>

</html>
</body>

</html>