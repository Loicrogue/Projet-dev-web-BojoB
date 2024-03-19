<?php
/* Smarty version 4.5.1, created on 2024-03-19 10:47:48
  from 'C:\www\a\Projet_web\templates\nav_foot.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_65f95f44126e10_25774268',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5a06e7942348076881128f2bc9bad046184fac9f' => 
    array (
      0 => 'C:\\www\\a\\Projet_web\\templates\\nav_foot.tpl',
      1 => 1710841145,
      2 => 'file',
    ),
  ),
  'cache_lifetime' => 120,
),true)) {
function content_65f95f44126e10_25774268 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link rel="stylesheet" href="assets/style_compte.css">
    <title>Bojob - Le titre en haut de la page</title>
    <script src="assets/script_compte.js" defer></script>

</head>

<body>
    <header>
        <nav>
          <a href="#" class="home pc tablette"><img src="images/home.png" class="menu-button" alt="Home" ></a>
    
          <a href="#" class="home phone" onclick="toggleMenu()"><img src="images/menu.png" class="menu-button" alt="Home" ></a>
          <img src="images/logo.png" alt="logo" class="logo phone">
    
          <a href="#" class="pc">Trouver une entreprise</a>
          <a href="#" class="pc actif">Trouver un job</a>
          <a href="#" class="pc">Gérer un profil</a>
          <a href="#" class="pc">Offres enregistrés</a>
    
          <a href="#" class="tablette">🔎 Entreprise</a>
          <a href="#" class="tablette">🔎 Job</a>
          <a href="#" class="tablette">🔎 Profil</a>
          <a href="#" class="tablette">💾 Offres</a>
    
          <a href="#"><img src="images/settings.png" alt="Settings" class="rotating-image settings-button"></a>
        </nav>
    
        <div class="menu phone" id="menu">
          <a href="#">🔎Entreprise</a>
          <a href="#">🔎Job</a>
          <a href="#">🔎Profil</a>
          <a href="#">💾Offres</a>
        </div>
      </header>

    <div class="sectioncontainer">                <!-- Début -->
    <h1>Le titre en haut de la page</h1>
       <div class="sectioncontainer"> <!-- Début -->
    <main>
        <h2>Rechercher un compte</h2>

        <form id="form_recherche">
            <div class="search-container">
                <img src="images/loupe.png" alt="Loupe" width="18px" height="18px" id="searchButton">
                <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un étudiant">
                <img src="images/close.png" alt="Close" width="12px" height="12px" id="resetButton">
            </div>

            <div class="cont1">
                <button id="Secteur">Filtre Secteur</button>
                <button id="Localite">Filtre Localité</button>
                <button id="Promotion">Filtre Promotion</button>
            </div>
        </form>
        <div class="addCompte">
            <button id="Ajouter" onclick="Ajouter()">Ajouter un compte</button>
        </div>
        
        <div class="sectioncontainer" id="sectioncontainer">
            
        </div>

    </main>
</div> <!-- Fin -->
    </div>                                        <!-- Fin -->
    
    <footer>
        <p><a href="">Réseaux</a> -  <a href="">Contact</a> - <a href="">Mentions légales</a></p>
        <p class="smalltxt">
           Bojob co. ©2024 Tout droits réservés
        </p>
    </footer>
</body>

</html><?php }
}
