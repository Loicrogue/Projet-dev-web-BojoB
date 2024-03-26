<?php
/* Smarty version 4.5.1, created on 2024-03-26 15:26:41
  from 'C:\www\Projet_\Projet-dev-web\templates\nav_foot.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6602db21e0fc18_03833631',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9ed87ed509ee36764485bad12a5d4ed749a41ba9' => 
    array (
      0 => 'C:\\www\\Projet_\\Projet-dev-web\\templates\\nav_foot.tpl',
      1 => 1711463152,
      2 => 'file',
    ),
  ),
  'cache_lifetime' => 1,
),true)) {
function content_6602db21e0fc18_03833631 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link rel="stylesheet" href="assets/style_rechercher_modifier.css">
    <title>Bojob - Rechercher un compte</title>
    <script src="assets/script_rechercher_modifier.js" defer></script>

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
    <h1>Rechercher un compte</h1>
       <div class="sectioncontainer"> <!-- Début -->
    <main>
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

            <div class="cadre1" id="1">
                <div class="part1_rechercher">
                    <div class="sous_part1_rechercher">
                        <img src="images/pilote.png" alt="Pilote" width="40px" height="40px" id="pilote">
                        <p id="nomPrenom">Prénom Nom</p>
                        <img src="images/crayon.png" alt="Crayon" width="25px" height="25px" id="crayon1" onclick="Modifier()">
                    </div>
                    <div class="sous_part1_rechercher">
                        <div>
                            <img src="images/profil.png" alt="Profil" id="profil">
                        </div>
            
                        <div class="sous_sous_part1_rechercher">
                            <div class="part_mail">
                                <img src="images/mail.png" alt="Mail" width="25px" height="25px" id="mail">
                                <p><input type="text" id="mail_rechercher" placeholder="ex : prenom.nom@exemple.fr"></p>
                            </div>
                            <div>
                                <p><input type="text" id="age_rechercher" placeholder="age : 18 ans"></p>
                            </div>
                            <div>
                                <p><input type="text" id="type_rechercher" placeholder="ex : Pilote"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="part2_rechercher">
                    <label for="description_rechercher">Description</label>
                    <textarea id="description_rechercher" placeholder="Exemple de texte..." rows="10"></textarea>
                </div>
                <div class="part3_rechercher">
                    <img src="images/crayon.png" alt="Crayon" width="25px" height="25px" id="crayon2" onclick="Modifier()">
                </div>
            </div>
            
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
