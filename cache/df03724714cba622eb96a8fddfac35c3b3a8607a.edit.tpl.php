<?php
/* Smarty version 4.5.1, created on 2024-03-27 08:13:55
  from 'C:\www\Projet-dev-web\views\entreprise\edit.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6603c7338a9c51_56171911',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e0f86e9b0c9ef2d37b5ba50af6cca8dcd465dc0d' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\entreprise\\edit.tpl',
      1 => 1711523547,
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
function content_6603c7338a9c51_56171911 (Smarty_Internal_Template $_smarty_tpl) {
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

  
  <div class="sectioncontainer">
    <!-- Début -->
    <main>
      <h2 id="edittitle"></h2>
      <form id="form_modif" action="https://bojob.fr/api/entreprises/update" method="post">
        <div class="cadre">
          <div class="part1">
            <div class="center">
              <div class="wrap">
                <label for="name">Nom</label>
                <input type="text" name="Nom" id="name" class="editinput">
              </div>
              <div class="wrap">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="editinput">
              </div>
              <div class="wrap">
                <label for="address">Adresse</label>
                <input type="text" name="adresse" id="address" class="editinput">
              </div>
              <div class="wrap">
                <label for="city">Ville</label>
                <input type="text" name="site" id="city" class="editinput">
              </div>
              <div class="wrap">
                <label for="website">Site web</label>
                <input type="text" name="site" id="website" class="editinput">
              </div>
            </div>
            <div class="center">
              <div class="align-left">
                <label for="logo">Logo</label>
                <input type="file" name="logo" id="logo" class="fileinput">
              </div>
              <div class="align-left">
                <label for="banner">Bannière</label>
                <input type="file" name="banniere" id="banner" class="fileinput">
              </div>
            </div>
            <div class="center">
              <div class="wrap">
                <label for="secteur">Secteur</label>
                <input type="text" name="secteur" id="secteur" class="editinput">
              </div>
              <div class="wrap">
                <label for="collab">Collaborateurs</label>
                <input type="text" name="collaborateur" id="collab" class="editinput">
              </div>
              <div class="wrap">
                <label for="creationdate">Année de création</label>
                <input type="text" name="creation" id="creationdate" class="editinput">
              </div>
              <div class="wrap">
                <label for="revenue">Chiffre d'affaires</label>
                <input type="text" name="CA" id="revenue" class="editinput">
              </div>
            </div>
          </div>
          <div class="part2">
            <div class="descriptioncontainer">
              <label for="description2">Description</label>
              <textarea type="text" name="description" id="description2" placeholder="Insérez votre texte..."></textarea>
            </div>

            <div class="appliquer">
              <button type="reset" id="supprimer">Supprimer</button>
              <button type="reset" id="annuler">Annuler</button>
              <button type="submit" id="confirmer">Confirmer</button>
            </div>
          </div>
        </div>
      </form>
    </main>
  </div> <!-- Fin -->


  <footer>
    <p><a href="">Réseaux</a> - <a href="">Contact</a> - <a href="">Mentions légales</a></p>
    <p class="smalltxt">
      Bojob co. ©2024 Tout droits réservés
    </p>
  </footer>
</body>

</html><?php }
}
