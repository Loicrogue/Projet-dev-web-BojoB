<?php
/* Smarty version 4.5.1, created on 2024-03-26 16:52:57
  from 'C:\www\Projet-dev-web\views\entreprise\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6602ef5919e821_88242177',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b3362eb6b6d5b759ea3591bbfcd6ed5fb8257dbe' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\entreprise\\index.tpl',
      1 => 1711468367,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6602ef5919e821_88242177 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
$_smarty_tpl->compiled->nocache_hash = '15087475446602ef59164a60_30064518';
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_20275710606602ef5919d317_39664129', "css");
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11336231146602ef5919dd28_15980045', "script");
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2121028986602ef5919e391_91908790', "content");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "views/templates/nav_foot.tpl");
}
/* {block "css"} */
class Block_20275710606602ef5919d317_39664129 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_20275710606602ef5919d317_39664129',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
styleEntreprise<?php
}
}
/* {/block "css"} */
/* {block "script"} */
class Block_11336231146602ef5919dd28_15980045 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_11336231146602ef5919dd28_15980045',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
javascript<?php
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_2121028986602ef5919e391_91908790 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_2121028986602ef5919e391_91908790',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

<br>
<form class="filters" id="form">
  <div class="search-container">
    <img src="/images/loupe.png" draggable="false" alt="Loupe" id="searchButton">
    <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un job">
    <img src="/images/cross.png" draggable="false" alt="Croix" id="resetButton"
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
