<?php
/* Smarty version 4.5.1, created on 2024-04-03 16:48:44
  from 'C:\www\Projet_\Projet-dev-web\templates\nav_foot.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_660d6c4cd84bc8_16750012',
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
function content_660d6c4cd84bc8_16750012 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link rel="stylesheet" href="assets/style_job_edit.css">
    <title>Bojob - Éditer une offre</title>
    <script src="assets/script_editJob.js" defer></script>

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
    <h1>Éditer une offre</h1>
       
    <div class="cont">
    <div class="haut">
      <input type="text" placeholder="Nom de l'offre*">
      <input type="text" placeholder="Nom de l'entreprise*">
    </div>

    <label for="description">Description du poste*</label>
    <textarea rows="6" type="text" id="description"></textarea>

    <label for="flag">Bannière</label>
    <input type="file" id="flag">

    <label>Promotion voulue*</label>
    <div id="prom">
      <div class="prom-col">
        <div>
          <input type="checkbox" id="A1I" />
          <label for="A1I">A1 info</label>
        </div>

        <div>
          <input type="checkbox" id="A2I" />
          <label for="A2I">A2 info</label>
        </div>
      </div>

      <div class="prom-col">
        <div>
          <input type="checkbox" id="A1B" />
          <label for="A1B">A1 BTP</label>
        </div>

        <div>
          <input type="checkbox" id="A2B" />
          <label for="A2B">A2 BTP</label>
        </div>

        <div>
          <input type="checkbox" id="A3B" />
          <label for="A3B">A3 BTP</label>
        </div>
      </div>
    </div>

    <label for="secteur">Secteur*</label>
    <select id="secteur" name="secteur"> 
      <option value="choose">- Choisissez le secteur -</option>
      <option value="1">- Choisissez le secteur -</option>
      <option value="2">- Choisissez le secteur -</option>
    </select>

    <label for="lieu">Lieu*</label>
    <select id="lieu" name="lieu"> 
      <option value="choose">- Choisissez l'addresse -</option>
      <option value="1">- Choisissez l'addresse -</option>
      <option value="2">- Choisissez l'addresse -</option>
    </select>

    <label for="salaire">Salaire</label>
    <textarea rows="1" type="text" id="salaire" ></textarea>

    <div class="btn">
      <button class="confirm">Confirmer</button>
      <button class="cancel">Annuler</button>
    </div>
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
