<?php
/* Smarty version 4.5.1, created on 2024-03-27 11:10:01
  from 'C:\www\Projet-dev-web\views\templates\login.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6603f079536bd2_48257057',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3a8bb3464b3de06b4e2789d00b9d243f73c62c64' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\templates\\login.tpl',
      1 => 1711534171,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6603f079536bd2_48257057 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->compiled->nocache_hash = '13297955026603f0795135c2_46801602';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11739870326603f079534d92_88273325', "css");
?>
.css">
  <title>Bojob.fr - <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_19058504946603f079535a79_98329350', "title");
?>
</title>
  <?php echo '<script'; ?>
 src="/assets/<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_4863562986603f079536126_84139308', "script");
?>
.js" defer><?php echo '</script'; ?>
>

</head>

<body>
  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_18426277946603f079536708_22283550', "content");
?>

</body>

</html><?php }
/* {block "css"} */
class Block_11739870326603f079534d92_88273325 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_11739870326603f079534d92_88273325',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
login<?php
}
}
/* {/block "css"} */
/* {block "title"} */
class Block_19058504946603f079535a79_98329350 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'title' => 
  array (
    0 => 'Block_19058504946603f079535a79_98329350',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
login<?php
}
}
/* {/block "title"} */
/* {block "script"} */
class Block_4863562986603f079536126_84139308 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_4863562986603f079536126_84139308',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
login<?php
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_18426277946603f079536708_22283550 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_18426277946603f079536708_22283550',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "content"} */
}
