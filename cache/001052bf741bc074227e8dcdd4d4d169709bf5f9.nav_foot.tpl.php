<?php
/* Smarty version 4.5.1, created on 2024-03-27 15:27:28
  from 'C:\www\Projet_\Projet-dev-web\templates\nav_foot.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_66042cd07de7c9_05191332',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9ed87ed509ee36764485bad12a5d4ed749a41ba9' => 
    array (
      0 => 'C:\\www\\Projet_\\Projet-dev-web\\templates\\nav_foot.tpl',
      1 => 1711463675,
      2 => 'file',
    ),
  ),
  'cache_lifetime' => 1,
),true)) {
function content_66042cd07de7c9_05191332 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link rel="stylesheet" href="assets/style_rechercher_modifier.css">
    <title>Bojob - Modifier un compte</title>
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
    <h1>Modifier un compte</h1>
       <div class="sectioncontainer">                <!-- Début -->
    <main>
        <form action="" method="POST" id="form_modif">
            <div class="cadre2">
                <div class="part1_modif">
                    <div>
                        <label for="nom">Nom</label>
                        <input type="text" id="nom">
                    </div>
                    <div>
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom">
                    </div>
                    <div>
                        <label for="age">Age</label>
                        <input type="text" id="age">
                    </div>
                    <div>
                        <label for="email">Email</label>    
                        <input type="email" id="email" autocomplete="on">
                    </div>
                    <div>
                        <label for="photo">Photo</label>
                        <input type="file" id="photo">
                    </div>
                    <div>
                        <label for="mdp">Mot de passe</label>
                        <input type="password" id="mdp">
                    </div>
                    <div>
                        <label for="typeCompte">Type de compte</label>
                        <input type="text" id="typeCompte">
                    </div>
                </div>
                <div class="part2_modif">
                    <label for="description_modif">Description</label>
                    <textarea type="text" id="description_modif" placeholder="Inserer votre texte..." rows="20"></textarea>
                
                    <div class="appliquer">
                        <button type="reset" id="supprimer">Supprimer</button>
                        <button type="reset" id="annuler" onclick="Annuler()">Annuler</button>
                        <button type="submit" id="confirmer">Confirmer</button>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>                                        <!-- Fin -->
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
