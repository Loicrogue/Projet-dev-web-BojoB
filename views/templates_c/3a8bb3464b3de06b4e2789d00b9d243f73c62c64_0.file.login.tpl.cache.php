<?php
/* Smarty version 4.5.1, created on 2024-03-26 16:53:51
  from 'C:\www\Projet-dev-web\views\templates\login.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6602ef8f7d87e5_85931767',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3a8bb3464b3de06b4e2789d00b9d243f73c62c64' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\templates\\login.tpl',
      1 => 1711465954,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6602ef8f7d87e5_85931767 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->compiled->nocache_hash = '3582529326602ef8f7c3379_12181973';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
  <link rel="stylesheet" href="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2157852756602ef8f7d6917_55762975', "css");
?>
.css">
  <title>Bojob.fr - <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_13763411416602ef8f7d73b2_52945076', "title");
?>
</title>
  <?php echo '<script'; ?>
 src="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_14359466966602ef8f7d7b75_33961053', "script");
?>
.js" defer><?php echo '</script'; ?>
>

</head>

<body>
  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_20556893486602ef8f7d82b8_84195431', "content");
?>

</body>

</html><?php }
/* {block "css"} */
class Block_2157852756602ef8f7d6917_55762975 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_2157852756602ef8f7d6917_55762975',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
login<?php
}
}
/* {/block "css"} */
/* {block "title"} */
class Block_13763411416602ef8f7d73b2_52945076 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'title' => 
  array (
    0 => 'Block_13763411416602ef8f7d73b2_52945076',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
login<?php
}
}
/* {/block "title"} */
/* {block "script"} */
class Block_14359466966602ef8f7d7b75_33961053 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_14359466966602ef8f7d7b75_33961053',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
login<?php
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_20556893486602ef8f7d82b8_84195431 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_20556893486602ef8f7d82b8_84195431',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "content"} */
}
