<?php
/* Smarty version 4.5.1, created on 2024-03-26 16:53:51
  from 'C:\www\Projet-dev-web\views\login\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6602ef8f77cd91_25464337',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0338e32da05b322b391bded69979e909110dd3d4' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\login\\index.tpl',
      1 => 1711465951,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6602ef8f77cd91_25464337 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
$_smarty_tpl->compiled->nocache_hash = '1637285206602ef8f74c284_17301090';
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_8631112756602ef8f77c453_63165713', "content");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "views/templates/login.tpl");
}
/* {block "content"} */
class Block_8631112756602ef8f77c453_63165713 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_8631112756602ef8f77c453_63165713',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>


<body>

    <form action="bojob.fr/api/connexion" method="post">
        <h2>Bienvenue sur Bojob,
            Connectez-vous afin de continuer.</h2>

        <input type="login" placeholder="Adresse e-mail">
        <input type="password" placeholder="Mot de passe">
        <a href="/password_help.html">Mot de passe oublié ?</a>
        <button>Se connecter</button>
    </form>

</body>
<?php
}
}
/* {/block "content"} */
}
