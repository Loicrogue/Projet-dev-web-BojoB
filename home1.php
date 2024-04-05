

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <script src="javascript.js"></script>
  <title>Offres enregistrées</title>

</head>

<body>
  <header>
    <nav>
    <div id="dataDisplay"></div>

      <a href="login.html" class="home pc"><img src="home.png" class="menu-button" alt="Home"></a>

      <a href="#" class="home phone" onclick="toggleMenu()"><img src="menu.png" class="menu-button"
          alt="Home"></a>
      <img src="logo.png" alt="logo" class="logo phone">

      <a href="entreprise.html" class="pc">Trouver une entreprise</a>
      <a href="trouver_un_job.html" class="pc">Trouver un job</a>
      <a href="profil.html" class="pc">Gérer un profil</a>
      <span><a href="#" class="pc">Offres enregistrées</a></span>
      <a href="#"><img src="settings.png" alt="Settings" class="rotating-image settings-button"></a>
    </nav>

    <div class="menu phone" id="menu">
      <a href="entreprise.html">🔎Entreprise</a>
      <a href="trouver_un_job.html">🔎Job</a>
      <a href="profil.html">🔎Profil</a>
      <a href="offres.html">💾Offres</a>
    </div>
  </header>
  <h1 class="strong"><strong>Offres enregistrées</strong></h1>
  <br>
 <!-- <button aria-expanded="false" type="button" onclick="RemoveOffres()" class="addbtn">
      Supprimer offres
  </button>-->
  <br>
  
 
  <div class="sectioncontainer" id="sectioncontainer">
      <section>
          <img src="image_6.png" class="companyicon">
          <h3 class="sectiontitle">Capgemini</h3>

          <div class="stars" id="stars">
              <img src="favori_3.png" onclick="RemoveOffres()"class="starrr">
          <div class="imgTxt">
              <img src="image_17.png" class="star">
              <p class="prout">nevergonnagive@you.up</p>
          </div>
          <div class="imgTxt">
              <img src="image_19.png" class="star">
              <p class="prout">8 rue nevergonnagive, 19651 Youupp</p>
          </div>
          <div class="imgTxt">
              <img src="image_18.png" class="star">
              <p class="prout">Entreprise.fr</p>
            
          </div>
          
          <div class="description">
              <h3 class="descriptiontitle">Description</h3>
              <p placeholder ="insérez votre">1234</p>
          </div>

          <div class="stats">
              <div class="stat">
                <span class="e1">
                  <h3>Promotion</h3>
                  <p>A2</p>
                </span>
                <span class="e2">
                  <h3>Lieu</h3>
                  <p>Marseille</p>
                </span>
              </div>
              
              <div class="stat">
                <span class ="e3">
                  <h3>Secteur</h3>
                  <p> Développement web</p>
                </span>
                <span class="e4">
                  <h3>Salaire</h3>
                  <p>99999€/an</p>
                </span>
              </div>

              </div>
          </div>
          
          
              
              <a href = "Postuler.html"><button type="submit">Redestination pour postuler</button></a>
</body>

          </div>
          
      </section>
  </div>
  


  <footer>
      <p><a href="">Réseaux</a> -  <a href="">Contact</a> - <a href="">Mentions légales</a><a></p>
      <p class="smalltxt">
         Bojob co. ©2024 Tout droits réservés
      </p>
  </footer>

</body>

</html>