<?php
/* Smarty version 4.5.1, created on 2024-03-27 08:12:31
  from 'C:\www\Projet-dev-web\views\entreprise\edit.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6603c6df682d44_67621243',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e0f86e9b0c9ef2d37b5ba50af6cca8dcd465dc0d' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\entreprise\\edit.tpl',
      1 => 1711523547,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6603c6df682d44_67621243 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
$_smarty_tpl->compiled->nocache_hash = '10882595526603c6df3bac63_76547509';
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_652197996603c6df680696_49066364', "css");
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10916047936603c6df681dc2_73727764', "script");
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_5755058646603c6df6825f8_52587445', "content");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "views/templates/nav_foot.tpl");
}
/* {block "css"} */
class Block_652197996603c6df680696_49066364 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_652197996603c6df680696_49066364',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
styleEntreprise<?php
}
}
/* {/block "css"} */
/* {block "script"} */
class Block_10916047936603c6df681dc2_73727764 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_10916047936603c6df681dc2_73727764',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
javascript<?php
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_5755058646603c6df6825f8_52587445 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_5755058646603c6df6825f8_52587445',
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
                <input type="text" name="site" id="city" class="editinput">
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
                <input type="text" name="secteur" id="secteur" class="editinput">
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
