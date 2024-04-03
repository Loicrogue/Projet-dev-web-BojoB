<?php
/* Smarty version 4.5.1, created on 2024-03-27 14:48:07
  from 'C:\www\Projet-dev-web\views\accueil\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_66042397551907_72520230',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '81e13a28ff94a7d43d09515b37bdb8b6ca3e41cb' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\accueil\\index.tpl',
      1 => 1711547282,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_66042397551907_72520230 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
$_smarty_tpl->compiled->nocache_hash = '21341008436604239751a7b2_55543863';
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1209715667660423975501a3_40844271', "css");
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_156422999066042397550c74_53043444', "script");
?>



<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1657398747660423975512c7_76751382', "content");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "views/templates/nav_foot.tpl");
}
/* {block "css"} */
class Block_1209715667660423975501a3_40844271 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'css' => 
  array (
    0 => 'Block_1209715667660423975501a3_40844271',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
accueil<?php
}
}
/* {/block "css"} */
/* {block "script"} */
class Block_156422999066042397550c74_53043444 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'script' => 
  array (
    0 => 'Block_156422999066042397550c74_53043444',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
accueil<?php
}
}
/* {/block "script"} */
/* {block "content"} */
class Block_1657398747660423975512c7_76751382 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_1657398747660423975512c7_76751382',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>


    <section class="header">
        <h1>Accueil</h1>
        <h2>Bonjour et bienvenue sur notre site</h2>
        <p>Ici vous pourrez chercher une entreprise, chercher des offres de stages, rechercher et créer un compte ou
            encore mettre en favori les offres de stages qui vous auront intéresser pour pouvoir ensuite les mettres
            en favori afin de postuler par la suite.</p>
    </section>


    <!-- debut du test -->



    <div class="popup" id="popup">
        <div class="popup__inner">
            <header class="popup__header">
                <kbd>esc</kbd><a href="#" id="popup__close" class="popup__close"></a>
            </header>
            <!--

-->
            <section>

                <h2 class="profile__name">Bart Veneman</h2>

            </section>
        </div><!-- /popup__inner -->
    </div><!-- /popup -->

    <!-- fin du test -->

    </header>

    </article>

    <main>
        <article class="article-accueil">
            <header class="article-title"> Top 3 Entreprise </header>



            <div class="article-content">
                <div class="article-logo"> </div>
                <div class="article-nom-entreprise" id="nom-entreprise1"> feur</div>

                <div id="stars1" class="article-ajust-star"></div>
            </div>

            <div class="article-content">
                <div class="article-logo"> </div>
                <div class="article-nom-entreprise" id="nom-entreprise2"> feur</div>

                <div id="stars2" class="article-ajust-star"></div>
            </div>

            <div class="article-content">
                <div class="article-logo"> </div>
                <div class="article-nom-entreprise" id="nom-entreprise3"> feur</div>

                <div id="stars3" class="article-ajust-star"></div>
            </div>
        </article>


        <article class="article-accueil">
            <header class="article-title"> Top 3 Offres </header>

            <div class="article-content">
                <section>
                    <header class="article-offre">
                        <h4 id="nom-offre1">Intitulé</h4>
                    </header>
                    <p class="article-text" id="entreprise1">Nom de l'entreprise</p>
            </section>
        </div>

        <div class="article-content">
            <section>
                <header class="article-offre">
                    <h4 id="nom-offre2">Intitulé</h4>
                </header>
                <p class="article-text" id="entreprise2">Nom de l'entreprise</p>
                </section>
            </div>

            <div class="article-content">
                <section>
                    <header class="article-offre">
                        <h4 id="nom-offre3">Intitulé</h4>
                    </header>
                    <p class="article-text" id="entreprise3">Nom de l'entreprise</p>
                </section>
            </div>
        </article>
    </main>
<?php
}
}
/* {/block "content"} */
}
