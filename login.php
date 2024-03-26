<?php
header("Access-Control-Allow-Origin: *"); // ressource accessible par n'importe quelle origine.
session_start();
//var_dump($_SESSION);

//var_dump($_SESSION);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
    <link rel="stylesheet" href="assets/login.css">
    <script src="assets/login.js" defer></script> 
    <title>Trouver un job</title>
</head>

<body>

    <form action="http://localhost/Projet_/Projet-dev-web/api/connexion" method="post">
        <h2>Bienvenue sur Bojob,
            Connectez-vous afin de continuer.</h2>

        <input type="login" placeholder="Adresse e-mail">
        <input type="password" placeholder="Mot de passe">
        <a href="/password_help.html">Mot de passe oublié ?</a>
        <button>Se connecter</button>
    </form>

</body>

</html>