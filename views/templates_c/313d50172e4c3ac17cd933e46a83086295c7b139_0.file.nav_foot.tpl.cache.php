<?php
/* Smarty version 4.5.1, created on 2024-03-26 16:53:24
  from 'C:\www\Projet-dev-web\views\templates\nav_foot.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6602ef74c68715_31685223',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '313d50172e4c3ac17cd933e46a83086295c7b139' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\templates\\nav_foot.tpl',
      1 => 1711468401,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6602ef74c68715_31685223 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->compiled->nocache_hash = '2823186686602ef74c2ba25_63701238';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
  <link rel="stylesheet" href="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_16563523576602ef74c666c2_47096476', "css");
?>
.css">
  <title>Bojob.fr - <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11541064066602ef74c674b7_28275004', "title");
?>
</title>
  <?php echo '<script'; ?>
 src="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15255037506602ef74c67c45_60840967', "script");
?>
.js" defer><?php echo '</script'; ?>
>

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

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_17921365636602ef74c68225_37260858', "content");
?>


  <footer>
    <p><a href="">Réseaux</a> - <a href="">Contact</a> - <a href="">Mentions légales</a></p>
    <p class="smalltxt">
      Bojob co. ©2024 Tout droits réservés
    </p>
  </footer>
</body>

</html><?php }
/* {block "css"} */
class Block_16563523576602ef74c666c2_47096476 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_16563523576602ef74c666c2_47096476',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "css"} */
/* {block "title"} */
class Block_11541064066602ef74c674b7_28275004 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'title' => 
  array (
    0 => 'Block_11541064066602ef74c674b7_28275004',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
default<?php
}
}
/* {/block "title"} */
/* {block "script"} */
class Block_15255037506602ef74c67c45_60840967 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_15255037506602ef74c67c45_60840967',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_17921365636602ef74c68225_37260858 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_17921365636602ef74c68225_37260858',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "content"} */
}
