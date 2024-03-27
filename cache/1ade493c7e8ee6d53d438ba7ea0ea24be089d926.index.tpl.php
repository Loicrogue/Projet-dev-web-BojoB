<?php
/* Smarty version 4.5.1, created on 2024-03-27 16:22:26
  from 'C:\www\Projet-dev-web\views\accueil\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_660439b2ed5286_71911795',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '81e13a28ff94a7d43d09515b37bdb8b6ca3e41cb' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\accueil\\index.tpl',
      1 => 1711547282,
      2 => 'file',
    ),
    '313d50172e4c3ac17cd933e46a83086295c7b139' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\templates\\nav_foot.tpl',
      1 => 1711551250,
      2 => 'file',
    ),
  ),
  'cache_lifetime' => 1,
),true)) {
function content_660439b2ed5286_71911795 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/assets/accueil.css">
  <link rel="stylesheet" href="/assets/popup.css">
  <title>Bojob.fr - default</title>
  <script src="/assets/accueil.js" defer></script>
    <script src="/assets/popup.js" defer></script>

</head>

<body>
  <header>
    <nav>
      <a href="/accueil" class="home pc tablette"><img src="/images/icons/home.png" class="menu-button" alt="Home"></a>

      <a href="" class="home phone" onclick="toggleMenu()"><img src="/images/icons/menu.png" class="menu-button"
          alt="Home"></a>
      <img src="/images/icons/logo.png" alt="logo" class="logo phone">

      <a href="/entreprise" class="pc">Trouver une entreprise</a>
      <a href="#" class="pc">Trouver un job</a>
      <a href="#" class="pc">Gérer un profil</a>
      <a href="#" class="pc">Offres enregistrés</a>

      <a href="/entreprise" class="tablette">🔎 Entreprise</a>
      <a href="#" class="tablette">🔎 Job</a>
      <a href="#" class="tablette">🔎 Profil</a>
      <a href="#" class="tablette">💾 Offres</a>

      <a href="#"><img src="/images/icons/settings.png" id="tet" alt="Settings" class="rotating-image settings-button"></a>
    </nav>

    <div class="menu phone" id="menu">
      <a href="/entreprise">🔎Entreprise</a>
      <a href="#">🔎Job</a>
      <a href="#">🔎Profil</a>
      <a href="#">💾Offres</a>
    </div>

    <!-- debut du test -->

    

    <div class="popup" id="popup">
      <div class="popup__inner">
        <header class="popup__header">
          <kbd>esc</kbd><a href="#" id="popup__close" class="popup__close"></a>
        </header>
        <div>
          <h2 class="profile__name">Compte</h2>


                      <p>Bienvenue, admin !</p>
            <a href="/logout" class="logout">Se déconnecter</a>

          

        </div>
      </div><!-- /popup__inner -->
    </div><!-- /popup -->

    <!-- fin du test -->

  </header>

  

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


  <footer>
    <p><a href="">Réseaux</a> - <a href="">Contact</a> - <a href="">Mentions légales</a></p>
    <p class="smalltxt">
      Bojob co. ©2024 Tout droits réservés
    </p>
  </footer>
</body>

</html><?php }
}
