<?php
/* Smarty version 4.5.1, created on 2024-03-28 16:00:29
  from 'C:\www\Projet-dev-web\views\templates\login.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6605860d79ed80_23682540',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3a8bb3464b3de06b4e2789d00b9d243f73c62c64' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\templates\\login.tpl',
      1 => 1711610715,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6605860d79ed80_23682540 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->compiled->nocache_hash = '9658926596605860d77bca0_54852505';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Bojob.fr, le site pour trouver un beau job !">
  <link rel="stylesheet" href="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_5213267726605860d79cb28_52989956', "css");
?>
.css">
  <title>Bojob.fr - <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_14585105146605860d79d7e3_49544162', "title");
?>
</title>
  <?php echo '<script'; ?>
 src="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_21221171306605860d79e056_39501720', "script");
?>
.js" defer><?php echo '</script'; ?>
>

</head>

<body>
  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_7322606816605860d79e7a3_99353500', "content");
?>

</body>

</html><?php }
/* {block "css"} */
class Block_5213267726605860d79cb28_52989956 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_5213267726605860d79cb28_52989956',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
login<?php
}
}
/* {/block "css"} */
/* {block "title"} */
class Block_14585105146605860d79d7e3_49544162 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'title' => 
  array (
    0 => 'Block_14585105146605860d79d7e3_49544162',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
login<?php
}
}
/* {/block "title"} */
/* {block "script"} */
class Block_21221171306605860d79e056_39501720 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_21221171306605860d79e056_39501720',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
login<?php
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_7322606816605860d79e7a3_99353500 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_7322606816605860d79e7a3_99353500',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "content"} */
}
