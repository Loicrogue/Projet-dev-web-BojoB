<?php
/* Smarty version 4.5.1, created on 2024-03-31 16:19:56
  from 'C:\www\Projet_\Projet-dev-web\templates\nav_foot.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6609710c529934_45619545',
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
function content_6609710c529934_45619545 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link rel="stylesheet" href="assets/style_rechercher_modifier.css">
    <title>Bojob - </title>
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
    <h1></h1>
       <div class="sectioncontainer">                <!-- Début -->
    
    <p id="edittitle" titre a voir </p>
    <main>
        
        <form action="" method="POST" id="form_modif">
            <div class="cadre2">
                <div class="part1_modif">
                    <div>
                        <label for="nom">Nom</label>
                        <input type="text" name="nom" class="nom_modif_cree" id="name">
                    </div>
                    <div>
                        <label for="prenom">Prénom</label>
                        <input type="text" name="prenom" class="prenom_modif_cree" id="name2">
                    </div>
                    <div>
                        <label for="age">Age</label>
                        <input type="text" name="age" id="age">
                    </div>
                    <div>
                        <label for="email">Email</label>    
                        <input type="email" name="mail" id="email" autocomplete="on">
                    </div>
                    <div>
                        <label for="photo">Photo</label>
                        <input type="file" name="photo" id="photo">
                    </div>
                    <div>
                        <label for="mdp">Mot de passe</label>
                        <input type="password" id="mdp">
                    </div>
                    <div>
                        <label for="typeCompte">Type de compte</label>
                        <input type="text" name="type_utilisateur" id="typeCompte">
                    </div>
                </div>
                <div class="part2_modif">
                    <label for="description_modif">Description</label>
                    <textarea type="text" name="description_" id="description_modif" placeholder="Inserer votre texte..." rows="20"></textarea>
                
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
