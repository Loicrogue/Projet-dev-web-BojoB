<?php
/* Smarty version 4.5.1, created on 2024-03-27 08:23:31
  from 'C:\www\Projet-dev-web\views\entreprise\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6603c9735b1196_22930220',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b3362eb6b6d5b759ea3591bbfcd6ed5fb8257dbe' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\entreprise\\index.tpl',
      1 => 1711468367,
      2 => 'file',
    ),
    '313d50172e4c3ac17cd933e46a83086295c7b139' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\templates\\nav_foot.tpl',
      1 => 1711468401,
      2 => 'file',
    ),
  ),
  'cache_lifetime' => 1,
),true)) {
function content_6603c9735b1196_22930220 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
  <link rel="stylesheet" href="/assets/styleEntreprise.css">
  <title>Bojob.fr - default</title>
  <script src="/assets/javascript.js" defer></script>

</head>

<body>
  <header>
    <nav>
      <a href="/accueil" class="home pc tablette"><img src="images/home.png" class="menu-button" alt="Home"></a>

      <a href="" class="home phone" onclick="toggleMenu()"><img src="images/menu.png" class="menu-button"
          alt="Home"></a>
      <img src="images/logo.png" alt="logo" class="logo phone">

      <a href="/entreprise" class="pc">Trouver une entreprise</a>
      <a href="#" class="pc">Trouver un job</a>
      <a href="#" class="pc">Gérer un profil</a>
      <a href="#" class="pc">Offres enregistrés</a>

      <a href="/entreprise" class="tablette">🔎 Entreprise</a>
      <a href="#" class="tablette">🔎 Job</a>
      <a href="#" class="tablette">🔎 Profil</a>
      <a href="#" class="tablette">💾 Offres</a>

      <a href="#"><img src="images/settings.png" alt="Settings" class="rotating-image settings-button"></a>
    </nav>

    <div class="menu phone" id="menu">
      <a href="/entreprise">🔎Entreprise</a>
      <a href="#">🔎Job</a>
      <a href="#">🔎Profil</a>
      <a href="#">💾Offres</a>
    </div>
  </header>

  
<br>
<form class="filters" id="form">
  <div class="search-container">
    <img src="/images/loupe.png" draggable="false" alt="Loupe" id="searchButton">
    <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un job">
    <img src="/images/cross.png" draggable="false" alt="Croix" id="resetButton"
      onclick="document.getElementById('form').reset()">
  </div>
  <div id="filters" class="filters">
    <div class="filter">
      <label name="secteur">Secteur</label>
      <select name="secteur" id="secteur" class="combobox">
      </select>
    </div>
    <div class="filter">
      <label name="localite">Localité</label>
      <select name="localite" id="ville" class="combobox">
      </select>
    </div>
    <div class="filter">
      <label name="note">Note</label>
      <select name="note" id="note" class="combobox">
      </select>
    </div>
  </div>
</form>
<br>
<button aria-expanded="false" type="button" onclick="ModifEntreprise('add', null)" class="hidden" id="addbtn">
  Ajouter entreprise
</button>
<br>
<div class="sectioncontainer" id="sectioncontainer">

</div>

<button type="button" onclick="AddMoreEntreprise(5)" class="addbtn" id="showmorebtn">
  Afficher plus d'entreprises
</button>


  <footer>
    <p><a href="">Réseaux</a> - <a href="">Contact</a> - <a href="">Mentions légales</a></p>
    <p class="smalltxt">
      Bojob co. ©2024 Tout droits réservés
    </p>
  </footer>
</body>

</html><?php }
}
