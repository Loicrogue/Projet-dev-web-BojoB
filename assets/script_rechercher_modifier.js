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

let CompteID = 2;
function Ajouter() {
  const dest = document.getElementById("sectioncontainer");
  const template = document.createElement("div");
  template.className = "cadre1";
  template.id = CompteID;
  template.innerHTML = templateCompte(CompteID);
  dest.appendChild(template);
  CompteID++;
};

function templateCompte(CompteID, description, nom, prenom) {
  return `
  <div class="part1_rechercher">
      <div class="sous_part1_rechercher">
          <img src="images/pilote.png" alt="Pilote" width="40px" height="40px" id="pilote">
          <p id="nomPrenom">lalala</p>
          <img src="images/crayon.png" alt="Crayon" width="25px" height="25px" id="crayon1" onclick="Modifier()">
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
      <textarea id="description_rechercher" placeholder="`+ description + `" rows="10"></textarea>
  </div>
  <div class="part3_rechercher">
      <img src="images/crayon.png" alt="Crayon" width="25px" height="25px" id="crayon2" onclick="Modifier()">
  </div>
  `;
}