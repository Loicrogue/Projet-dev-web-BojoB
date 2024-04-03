<?php
/* Smarty version 4.5.1, created on 2024-03-27 10:59:45
  from 'C:\www\Projet-dev-web\views\templates\phpVerifLoggedIn.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6603ee117e0ff5_62400611',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4d5310f6e576655181cb830cc42b006a61c4f508' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\templates\\phpVerifLoggedIn.tpl',
      1 => 1711533518,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6603ee117e0ff5_62400611 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->compiled->nocache_hash = '1468126603ee117c9379_47760789';
echo '<?php'; ?>

    session_start();
    var_dump($_SESSION);
    header("Access-Control-Allow-Origin: *");

    if (!isset ($_SESSION['login'])) {
        header("Location: /login"); // redirection
        exit; // arrêt du script
    }
<?php echo '?>';
}
}
