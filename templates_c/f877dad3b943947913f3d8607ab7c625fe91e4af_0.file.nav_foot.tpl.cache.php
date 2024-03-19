<?php
/* Smarty version 4.5.1, created on 2024-03-19 09:58:59
  from 'C:\www\Projet-dev-web\templates\nav_foot.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_65f953d3911458_25291525',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f877dad3b943947913f3d8607ab7c625fe91e4af' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\templates\\nav_foot.tpl',
      1 => 1710838738,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_65f953d3911458_25291525 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->compiled->nocache_hash = '27591124965f953d38d2651_25920378';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link rel="stylesheet" href="assets/<?php echo $_smarty_tpl->tpl_vars['CSS']->value;?>
.css">
    <title>Bojob - <?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</title>
    <?php echo '<script'; ?>
 src="assets/<?php echo $_smarty_tpl->tpl_vars['script']->value;?>
.js" defer><?php echo '</script'; ?>
>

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
    <h1><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</h1>
       <?php echo $_smarty_tpl->tpl_vars['content']->value;?>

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
