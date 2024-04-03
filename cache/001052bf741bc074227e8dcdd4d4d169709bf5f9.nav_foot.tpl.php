<?php
/* Smarty version 4.5.1, created on 2024-04-03 16:00:17
  from 'C:\www\Projet_\Projet-dev-web\templates\nav_foot.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_660d60f1876394_41942503',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9ed87ed509ee36764485bad12a5d4ed749a41ba9' => 
    array (
      0 => 'C:\\www\\Projet_\\Projet-dev-web\\templates\\nav_foot.tpl',
      1 => 1712059241,
      2 => 'file',
    ),
  ),
  'cache_lifetime' => 1,
),true)) {
function content_660d60f1876394_41942503 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link rel="stylesheet" href="assets/style_postuler.css">
    <title>Bojob - Postuler</title>
    <script src="assets/script.js" defer></script>

</head>

<body>
    <header>
        <nav>
          <a href="#" class="home pc tablette"><img src="images/home.png" class="menu-button" alt="Home" ></a>
    
          <a href="#" class="home phone" onclick="toggleMenu()"><img src="images/menu.png" class="menu-button" alt="Home" ></a>
          <img src="images/logo.png" alt="logo" class="logo phone">
    
          <a href="#" class="pc">Trouver une entreprise</a>
          <a href="#" class="pc">Trouver un job</a>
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
    <h1>Postuler</h1>
       
    <div class="cont">
    <div>
      <h3 id="nomstage">Programmeur python</h3>
      <label id="nomentreprise">Chez Aztek<label>
    </div>

    <label">Description du poste</label>
    <p id="description"></p>
    <form id="form">
      <label>Lettre de motivation</label>
      <textarea type="text id="textarea" placeholder="..."></textarea>

      <label>CV*</label>
      <br>
      <input type="file">
      <div class="btn">
        <button type="submit" class="confirm">Confirmer</button>
        <button class="cancel" id="annuler" onclick="annuler()">Annuler</button>
      </div>
    </form>
  </div>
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
