<?php
session_start();  
var_dump($_SESSION);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
  <link rel="stylesheet" href="assets/styleEntreprise.css">
  <title>BojoB.fr</title>
  <script src="assets/javascript.js" defer></script>
  

</head>

<body>
  <header>
    <nav>
      <a href="index.html" class="home pc tablette"><img src="images/home.png" class="menu-button" draggable="false"
          alt="Home"></a>

      <a href="#" class="home phone" onclick="toggleMenu()"><img src="images/menu.png" draggable="false"
          class="menu-button" alt="Home"></a>
      <img src="images/logo.png" alt="logo" draggable="false" class="logo phone">

      <a href="#" class="pc actif">Trouver une entreprise</a>
      <a href="#" class="pc ">Trouver un job</a>
      <a href="#" class="pc">Gérer un profil</a>
      <a href="#" class="pc">Offres enregistrés</a>

      <a href="#" class="tablette">🔎 Entreprise</a>
      <a href="#" class="tablette">🔎 Job</a>
      <a href="#" class="tablette">🔎 Profil</a>
      <a href="#" class="tablette">💾 Offres</a>

      <a href="#"><img src="images/gear.png" draggable="false" alt="Settings"
          class="rotating-image settings-button"></a>
    </nav>

    <div class="menu phone" id="menu">
      <a href="#">🔎Entreprise</a>
      <a href="#">🔎Job</a>
      <a href="#">🔎Profil</a>
      <a href="#">💾Offres</a>
    </div>
  </header>
  <br>
  <form class="filters" id="form">
    <div class="search-container">
      <img src="images/loupe.png" draggable="false" alt="Loupe" id="searchButton">
      <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un job">
      <img src="images/cross.png" draggable="false" alt="Croix" id="resetButton"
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

  <footer>
    <p><a href="">Réseaux</a> - <a href="">Contact</a> - <a href="">Mentions légales</a><a></p>
    <p class="smalltxt">
      Bojob co. ©2024 Tout droits réservés
    </p>
  </footer>
</body>

</html>