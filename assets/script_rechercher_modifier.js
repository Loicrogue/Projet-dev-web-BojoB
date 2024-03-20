function toggleMenu() {
  let menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

/*Changer de page*/
function Modifier() {
  window.location.href = "creer_modif_suppr_etudiant.php";
};

function Annuler() {
  window.location.href = "rechercher_etudiant.php";
};

let CompteID = 0;
function Ajouter() {
  const dest = document.getElementById("sectioncontainer");
  const template = document.createElement("section");
  template.innerHTML = templateCompte(CompteID);
  // appel de la fonction coloriage
  dest.appendChild(template);
  CompteID++;
};

// coloriage fond cadre1
function changement_couleur_fond(){
  document.getElementById("cadre1")
  console.log();
};

function templateCompte(CompteID) {
  return `
  <div class="cadre1" id="`+ CompteID +`">
      <div class="part1_rechercher">
          <div class="sous_part1_rechercher">
              <img src="images/pilote.png" alt="Pilote" width="40px" height="40px" id="pilote">
              <p id="nomPrenom">Prénom Nom</p>
              <img src="images/crayon.png" alt="Crayon" width="25px" height="25px" id="crayon1" href="creer_modif_suppr_etudiant.php">
          </div>
          <div class="sous_part1_rechercher">
              <div>
                  <img src="images/profil.png" alt="Profil" id="profil">
              </div>
    
              <div class="sous_sous_part1_rechercher">
                  <div class="part_mail">
                      <img src="images/mail.png" alt="Mail" width="25px" height="25px" id="mail">
                      <p><input type="text" id="mail_rechercher" placeholder="ex : prenom.nom@exemple.fr"></p>
                  </div>
                  <div>
                      <p><input type="text" id="age_rechercher" placeholder="age : 18 ans"></p>
                  </div>
                  <div>
                      <p><input type="text" id="type_rechercher" placeholder="ex : Pilote"></p>
                  </div>
              </div>
          </div>
      </div>
      <div class="part2_rechercher">
          <label for="description_rechercher">Description</label>
          <textarea id="description_rechercher" placeholder="Exemple de texte..." rows="10"></textarea>
      </div>
      <div class="part3_rechercher">
          <img src="images/crayon.png" alt="Crayon" width="25px" height="25px" id="crayon2" onclick="Modifier()">
      </div>
  </div>
  `;
}