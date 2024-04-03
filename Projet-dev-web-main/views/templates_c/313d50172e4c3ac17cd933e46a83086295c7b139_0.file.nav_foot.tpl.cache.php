<?php
/* Smarty version 4.5.1, created on 2024-03-27 14:48:05
  from 'C:\www\Projet-dev-web\views\templates\nav_foot.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_66042395a6abc3_59007742',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '313d50172e4c3ac17cd933e46a83086295c7b139' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\templates\\nav_foot.tpl',
      1 => 1711547276,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_66042395a6abc3_59007742 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->compiled->nocache_hash = '70324346866042395a45f53_09869996';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_45173548166042395a5f1a3_49063637', "css");
?>
.css">
  <link rel="stylesheet" href="/assets/popup.css">
  <title>Bojob.fr - <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_148118898366042395a5fbe7_57725862', "title");
?>
</title>
  <?php echo '<script'; ?>
 src="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_43703206166042395a60352_03109133', "script");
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

      <a href="" class="home phone" onclick="toggleMenu()"><img src="/images/icons/menu.png" class="menu-button"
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
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_5211816266042395a6a5e4_78320411', "content");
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
class Block_45173548166042395a5f1a3_49063637 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_45173548166042395a5f1a3_49063637',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "css"} */
/* {block "title"} */
class Block_148118898366042395a5fbe7_57725862 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'title' => 
  array (
    0 => 'Block_148118898366042395a5fbe7_57725862',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
default<?php
}
}
/* {/block "title"} */
/* {block "script"} */
class Block_43703206166042395a60352_03109133 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_43703206166042395a60352_03109133',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_5211816266042395a6a5e4_78320411 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_5211816266042395a6a5e4_78320411',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "content"} */
}
