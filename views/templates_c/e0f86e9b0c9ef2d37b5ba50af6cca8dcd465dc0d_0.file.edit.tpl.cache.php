<?php
/* Smarty version 4.5.1, created on 2024-03-27 10:16:50
  from 'C:\www\Projet-dev-web\views\entreprise\edit.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6603e4028ee526_04573758',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e0f86e9b0c9ef2d37b5ba50af6cca8dcd465dc0d' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\entreprise\\edit.tpl',
      1 => 1711531008,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6603e4028ee526_04573758 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
$_smarty_tpl->compiled->nocache_hash = '3299986346603e4028b1683_24871718';
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_14829645356603e4028ecb01_98566631', "css");
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2100570526603e4028ed904_12295861', "script");
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_7080824256603e4028edfa5_11416983', "content");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "views/templates/nav_foot.tpl");
}
/* {block "css"} */
class Block_14829645356603e4028ecb01_98566631 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_14829645356603e4028ecb01_98566631',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
entreprise<?php
}
}
/* {/block "css"} */
/* {block "script"} */
class Block_2100570526603e4028ed904_12295861 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_2100570526603e4028ed904_12295861',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
entreprise<?php
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_7080824256603e4028edfa5_11416983 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_7080824256603e4028edfa5_11416983',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <div class="sectioncontainer">
    <!-- Début -->
    <main>
      <h2 id="edittitle"></h2>
      <form id="form_modif" action="https://bojob.fr/api/entreprises/update" method="post">
        <div class="cadre">
          <div class="part1">
            <div class="center">
              <div class="wrap">
                <label for="name">Nom</label>
                <input type="text" name="Nom" id="name" class="editinput">
              </div>
              <div class="wrap">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="editinput">
              </div>
              <div class="wrap">
                <label for="address">Adresse</label>
                <input type="text" name="adresse" id="address" class="editinput">
              </div>
              <div class="wrap">
                <label for="city">Ville</label>
                <select type="text" name="ville" id="ville" class="editinput">
                </select>
              </div>
              <div class="wrap">
                <label for="website">Site web</label>
                <input type="text" name="site" id="website" class="editinput">
              </div>
            </div>
            <div class="center">
              <div class="align-left">
                <label for="logo">Logo</label>
                <input type="file" name="logo" id="logo" class="fileinput">
              </div>
              <div class="align-left">
                <label for="banner">Bannière</label>
                <input type="file" name="banniere" id="banner" class="fileinput">
              </div>
            </div>
            <div class="center">
              <div class="wrap">
                <label for="secteur">Secteur</label>
                <select type="text" name="secteur" id="secteur" class="editinput">
                </select>
              </div>
              <div class="wrap">
                <label for="collab">Collaborateurs</label>
                <input type="text" name="collaborateur" id="collab" class="editinput">
              </div>
              <div class="wrap">
                <label for="creationdate">Année de création</label>
                <input type="text" name="creation" id="creationdate" class="editinput">
              </div>
              <div class="wrap">
                <label for="revenue">Chiffre d'affaires</label>
                <input type="text" name="CA" id="revenue" class="editinput">
              </div>
            </div>
          </div>
          <div class="part2">
            <div class="descriptioncontainer">
              <label for="description2">Description</label>
              <textarea type="text" name="description" id="description2" placeholder="Insérez votre texte..."></textarea>
            </div>

            <div class="appliquer">
              <button type="reset" id="supprimer">Supprimer</button>
              <button type="reset" id="annuler">Annuler</button>
              <button type="submit" id="confirmer">Confirmer</button>
            </div>
          </div>
        </div>
      </form>
    </main>
  </div> <!-- Fin -->
<?php
}
}
/* {/block "content"} */
}
