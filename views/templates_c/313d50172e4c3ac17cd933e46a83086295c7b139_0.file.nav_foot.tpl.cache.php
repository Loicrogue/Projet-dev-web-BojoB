<?php
/* Smarty version 4.5.1, created on 2024-03-28 08:31:53
  from 'C:\www\Projet-dev-web\views\templates\nav_foot.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_66051ce9d53157_72997042',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '313d50172e4c3ac17cd933e46a83086295c7b139' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\templates\\nav_foot.tpl',
      1 => 1711611110,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_66051ce9d53157_72997042 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->compiled->nocache_hash = '122706000566051ce9d0fb43_28834781';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Bojob.fr, le site pour trouver un beau job !">
    <link rel="preload" href="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_53080083066051ce9d48633_95858632', "css");
?>
.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link rel="stylesheet" href="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_85791891966051ce9d49254_94543778', "css");
?>
.css"></noscript>
  <link rel="stylesheet" href="/assets/popup.css">
  <title>Bojob.fr - <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_138176591666051ce9d49875_29716568', "title");
?>
</title>
  <?php echo '<script'; ?>
 src="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_131898751666051ce9d4a0d2_93506599', "script");
?>
.js" defer><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="/assets/popup.js" defer><?php echo '</script'; ?>
>

</head>

<body>
  <header>
    <nav>
      <a href="/accueil" class="home pc tablette"><img src="/images/icons/home.png" class="menu-button" alt="Home"></a>

      <a href="" class="home phone" onclick="toggleMenu()"><img src="/images/icons/menu.png" class="menu-button" alt="Home"></a>
      <img src="/images/icons/logo.png" alt="logo" class="logo phone">

      <a href="/entreprise" class="pc">Trouver une entreprise</a>
      <a href="#" class="pc">Trouver un job</a>
      <a href="#" class="pc">Gérer un profil</a>
      <a href="#" class="pc">Offres enregistrés</a>

      <a href="/entreprise" class="tablette">🔎 Entreprise</a>
      <a href="#" class="tablette">🔎 Job</a>
      <a href="#" class="tablette">🔎 Profil</a>
      <a href="#" class="tablette">💾 Offres</a>

      <a href="#"><img src="/images/icons/settings.png" id="tet" alt="Settings" class="rotating-image settings-button"></a>
    </nav>

    <div class="menu phone" id="menu">
      <a href="/entreprise">🔎Entreprise</a>
      <a href="#">🔎Job</a>
      <a href="#">🔎Profil</a>
      <a href="#">💾Offres</a>
    </div>

    <!-- debut du test -->

    <?php $_smarty_tpl->_assignInScope('utilisateur', $_SESSION['login']);?>


    <div class="popup" id="popup">
      <div class="popup__inner">
        <header class="popup__header">
          <kbd>esc</kbd><a href="#" id="popup__close" class="popup__close"></a>
        </header>
        <div>
          <h2 class="profile__name">Compte</h2>


          <?php if ($_smarty_tpl->tpl_vars['utilisateur']->value != '') {?>
            <p>Bienvenue, <?php echo $_smarty_tpl->tpl_vars['utilisateur']->value;?>
 !</p>
            <a href="/logout" class="logout">Se déconnecter</a>

          <?php } else { ?>
                      <?php }?>


        </div>
      </div><!-- /popup__inner -->
    </div><!-- /popup -->

    <!-- fin du test -->

  </header>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10008514566051ce9d52b23_55524047', "content");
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
class Block_53080083066051ce9d48633_95858632 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_53080083066051ce9d48633_95858632',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "css"} */
/* {block "css"} */
class Block_85791891966051ce9d49254_94543778 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_85791891966051ce9d49254_94543778',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "css"} */
/* {block "title"} */
class Block_138176591666051ce9d49875_29716568 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'title' => 
  array (
    0 => 'Block_138176591666051ce9d49875_29716568',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
default<?php
}
}
/* {/block "title"} */
/* {block "script"} */
class Block_131898751666051ce9d4a0d2_93506599 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_131898751666051ce9d4a0d2_93506599',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_10008514566051ce9d52b23_55524047 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_10008514566051ce9d52b23_55524047',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "content"} */
}
