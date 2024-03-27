<?php
/* Smarty version 4.5.1, created on 2024-03-27 14:48:05
  from 'C:\www\Projet-dev-web\views\entreprise\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_660423959d3812_76424635',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b3362eb6b6d5b759ea3591bbfcd6ed5fb8257dbe' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\entreprise\\index.tpl',
      1 => 1711547280,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_660423959d3812_76424635 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
$_smarty_tpl->compiled->nocache_hash = '42918971660423959990f8_52172020';
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_997176459660423959d21d2_43217863', "css");
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1352780454660423959d2d16_74081800', "script");
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2383153660423959d33a5_70586328', "content");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "views/templates/nav_foot.tpl");
}
/* {block "css"} */
class Block_997176459660423959d21d2_43217863 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_997176459660423959d21d2_43217863',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
entreprise<?php
}
}
/* {/block "css"} */
/* {block "script"} */
class Block_1352780454660423959d2d16_74081800 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_1352780454660423959d2d16_74081800',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
entreprise<?php
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_2383153660423959d33a5_70586328 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_2383153660423959d33a5_70586328',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

<br>
<form class="filters" id="form">
  <div class="search-container">
    <img src="/images/icons/loupe.png" draggable="false" alt="Loupe" id="searchButton">
    <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un job">
    <img src="/images/icons/cross.png" draggable="false" alt="Croix" id="resetButton"
      onclick="document.getElementById('form').reset()">
  </div>
  <div id="filters" class="filters">
    <div class="filter">
      <label name="secteur">Secteur</label>
      <select name="secteur" id="secteur" class="combobox">
      </select>
    </div>
    <div class="filter">
      <label name="localite">Localité</label>
      <select name="localite" id="ville" class="combobox">
      </select>
    </div>
    <div class="filter">
      <label name="note">Note</label>
      <select name="note" id="note" class="combobox">
      </select>
    </div>
  </div>
</form>
<br>
<button aria-expanded="false" type="button" onclick="ModifEntreprise('add', null)" class="hidden" id="addbtn">
  Ajouter entreprise
</button>
<br>
<div class="sectioncontainer" id="sectioncontainer">

</div>

<button type="button" onclick="AddMoreEntreprise(5)" class="addbtn" id="showmorebtn">
  Afficher plus d'entreprises
</button>
<?php
}
}
/* {/block "content"} */
}
