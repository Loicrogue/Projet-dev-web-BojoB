<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Bojob.fr, le site pour trouver un beau job !">
  {* <link rel="stylesheet" href="/assets/{block name="css"}{/block}.css"> *}
  <link rel="preload" href="/assets/{block name="css"}{/block}.css" as="style"
    onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link rel="stylesheet" href="/assets/{block name="css"}{/block}.css">
  </noscript>
  <link rel="stylesheet" href="/assets/popup.css">
  <link rel="stylesheet" href="/assets/navfoot.css">
  <title>Bojob.fr - {block name="title"}default{/block}</title>
  <script src="/assets/popup.js" defer></script>
  <script src="/assets/app.js" defer></script>
  <script src="/assets/{block name="script"}{/block}.js" defer></script>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#2d89ef">
  <meta name="theme-color" content="#ffffff">
  <link rel="manifest" href="manifest.json">

</head>

<body>
  <header>
    <nav>
      <a href="/accueil" class="home pc tablette"><img src="/images/icons/home.webp" class="menu-button" alt="Home"></a>

      <a href="" class="home phone" type="button" id="toggleButton"><img src="/images/icons/menu.webp"
          class="menu-button" alt="Home"></a>
      <img src="/images/icons/logo.webp" alt="logo" class="logo phone">

      <a href="/entreprise" class="pc">Trouver une entreprise</a>
      <a href="/offres" class="pc">Trouver un job</a>
      <a href="/compte" class="pc">Gérer un profil</a>
      <a href="/wishlist" class="pc">Offres enregistrés</a>

      <a href="/entreprise" class="tablette">🔎 Entreprise</a>
      <a href="/offres" class="tablette">🔎 Job</a>
      <a href="/compte" class="tablette">🔎 Profil</a>
      <a href="/wishlist" class="tablette">💾 Offres</a>

      <a href="#"><img src="/images/icons/settings.webp" id="tet" alt="Settings"
          class="rotating-image settings-button"></a>
    </nav>

    <div class="menu phone" id="menu">
      <a href="/entreprise">🔎Entreprise</a>
      <a href="/offres">🔎Job</a>
      <a href="/compte">🔎Profil</a>
      <a href="/wishlist">💾Offres</a>
    </div>

    <!-- debut du test -->

    {assign var="utilisateur" value=$smarty.session.login}


    <div class="popup" id="popup">
      <div class="popup__inner">
        <header class="popup__header">
          <kbd>esc</kbd><a href="#" id="popup__close" class="popup__close"></a>
        </header>
        <div>
          <h2 class="profile__name">Compte</h2>


          {if $utilisateur != ""}
            <p>Bienvenue, {$utilisateur} !</p>
            <a href="/logout" class="logout">Se déconnecter</a>

          {else}
            {* Utilisateur non connecté
                echo "<p>Vous n'êtes pas connecté.</p>";
                echo '<a href="connexion.php">Se connecter</a>';
                header("Location: http://localhost/Projet_/Projet-dev-web/login.php"); *}
          {/if}


        </div>
      </div><!-- /popup__inner -->
    </div><!-- /popup -->

    <!-- fin du test -->

  </header>

  {block name="content"}{/block}

  <footer>
    <p><a href="">Réseaux</a> - <a href="">Contact</a> - <a href="">Mentions légales</a></p>
    <p class="smalltxt">
      Bojob co. ©2024 Tout droits réservés
    </p>
  </footer>
</body>

</html>