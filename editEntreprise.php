

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
  <link rel="stylesheet" href="assets/styleEntreprise.css">
  <title>BojoB.fr</title>
  <script src="assets/javascript.js" defer></script>
  <script src="assets/addEntreprise.js" defer></script>
  <script src="assets/deleteEntreprise.js" defer></script>
</head>

<body>
  <header>
    <nav>
      <a href="#" class="home pc tablette"><img src="images/home.png" class="menu-button" alt="Home"></a>

      <a href="#" class="home phone" onclick="toggleMenu()"><img src="images/menu.png" class="menu-button"
          alt="Home"></a>
      <img src="images/logo.png" alt="logo" class="logo phone">

      <a href="entreprise.html" class="pc actif">Trouver une entreprise</a>
      <a href="#" class="pc ">Trouver un job</a>
      <a href="#" class="pc">Gérer un profil</a>
      <a href="#" class="pc">Offres enregistrés</a>

      <a href="entreprise.html" class="tablette">🔎 Entreprise</a>
      <a href="#" class="tablette">🔎 Job</a>
      <a href="#" class="tablette">🔎 Profil</a>
      <a href="#" class="tablette">💾 Offres</a>

      <a href="#"><img src="images/gear.png" alt="Settings" class="rotating-image settings-button"></a>
    </nav>

    <div class="menu phone" id="menu">
      <a href="entreprise.html">🔎Entreprise</a>
      <a href="#">🔎Job</a>
      <a href="#">🔎Profil</a>
      <a href="#">💾Offres</a>
    </div>
  </header>
  <div class="sectioncontainer"> <!-- Début -->
    <main>
      <h2 id="edittitle"></h2>
      <form id="form_modif" action="http://localhost/Projet_/Projet-dev-web/api/entreprises/update" method="post">
        <div class="cadre">
          <div class="part1">
            <div class="center">
              <div class="wrap">
                <label for="name">Nom</label>
                <input type="text" name="Nom" id="name" class="editinput">
              </div>
              <div class="wrap">
                <label for="email">Email</label>
                <input type="email" id="email" class="editinput">
              </div>
              <div class="wrap">
                <label for="address">Adresse</label>
                <input type="text" name="adresse" id="address" class="editinput">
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
                <label for="collab">Collaborateurs</label>
                <input type="text" name="collaborateur" id="collab" class="editinput">
              </div>
              <div class="wrap">
                <label for="creationdate">Année de création</label>
                <input type="text" name="creation" id="creationdate" class="editinput">
              </div>
              <!-- <div class="wrap">
                <label for="avgage">Age moyen</label>
                <input type="text" id="avgage" class="editinput">
              </div> -->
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
  <footer>
    <p><a href="">Réseaux</a> - <a href="">Contact</a> - <a href="">Mentions légales</a><a></p>
    <p class="smalltxt">
      Bojob co. ©2024 Tout droits réservés
    </p>
  </footer>
</body>

</html>