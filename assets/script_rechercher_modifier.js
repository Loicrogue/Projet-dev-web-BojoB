let entrepriseID = 0;
let userPerms = 2; // 0 = Etudiant, 1 = Pilote, 2 = Admin

let secteurs = ["Tous"];
let localite = ["Toutes"];
let note = ["Pas de filtre", "Croissant", "Décroissant"];
let nbpostul = ["Pas de filtre", "Croissant", "Décroissant"]
let IDSelect = 0;

let apiUrl = '/Projet/Projet-dev-web/api/entreprises/pilotes';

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
  template.innerHTML = templateCompte(CompteID, "test", "test", "tesaat", "@tamere", 422, 'je suis un user');
  dest.appendChild(template);
  CompteID++;
};

function templateCompte(CompteID, description, nom, prenom, mail, age, user) {
  return `
  <div class="part1_rechercher">
      <div class="sous_part1_rechercher">
          <img src="images/pilote.png" alt="Pilote" width="40px" height="40px" id="pilote">
          <p id="nomPrenom">`+ nom, prenom +`</p>
          <img src="images/crayon.png" alt="Crayon" width="25px" height="25px" id="crayon1" onclick="Modifier()">
      </div>
      <div class="sous_part1_rechercher">
          <div>
              <img src="images/profil.png" alt="Profil" id="profil">
          </div>

          <div class="sous_sous_part1_rechercher">
              <div class="part_mail">
                  <img src="images/mail.png" alt="Mail" width="25px" height="25px" id="mail">
                  <p>Mail : `+ mail +`</p>
              </div>
              <div>
                  <p> Age : `+ age + `</p>
              </div>
              <div>
                  <p>Type d'utilisateur : `+ user + `</p>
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


function AddCompte() {

  fetch(apiUrl)
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      const dest = document.getElementById("sectioncontainer");
      const template = document.createElement("section");
      template.setAttribute("id", "entreprise" + entrepriseID)

      try {
        template.innerHTML = templateCompte(CompteID, "test", "test", "tesaat", "@tamere", 422, 'je suis un user');
      } catch (error) {
        return;
      }
      dest.appendChild(template);
      let j = entrepriseID
      setTimeout(function () {
        AddStars(Math.floor(data[j].moyenne_note), j);

      }, 10);
      CheckPerms(entrepriseID);
      entrepriseID++;
    });
}


function AddMoreCompte(nb) {
  for (let i = 0; i < nb; i++) {
    AddEntreprise();
  }
}

function AddFilter(name, table) {
  if (name != "note" && name != "nbpostul") {
    const url = "https://bojob.fr/api/" + name;

    fetch(url)
      .then((response) => {
        return response.json();
      })
      .then((data) => {
        for (let i = 0; i < data.length; i++) {
          if (name == "secteur") {
            table.push(data[i].activite);
          }
          else if (name == "ville") {
            table.push(data[i].nom_ville);
          }
        }

        let s = ""
        for (let i = 0; i < table.length; i++) {
          s += `<option value="` + table[i] + `">` + table[i] + `</option>`;
        }
        document.getElementById(name).innerHTML = s;
      });
  }
  else {
    let s = ""
    for (let i = 0; i < table.length; i++) {
      s += `<option value="` + table[i] + `">` + table[i] + `</option>`;
    }
    document.getElementById(name).innerHTML = s;
  }

}

function CheckPerms(entrepriseID) {
  switch (userPerms) {
    case 0: // Etudiant 
      document.getElementById("edit" + entrepriseID).className = "hidden";
      document.getElementById("addbtn").className = "hidden";
      break;
    case 1: // Pilote
      document.getElementById("edit" + entrepriseID).className = "hidden";
      document.getElementById("addbtn").className = "hidden";
      break;
    case 2: // Admin
      document.getElementById("edit" + entrepriseID).className = "icon";
      document.getElementById("addbtn").className = "addbtn";
      break;
  }
}


window.onclick = e => {
  const regexEdit = /edit\d/;
  if (regexEdit.test(e.target.id)) {
    ModifEntreprise("edit", e.target.id.replace(/^\D+/g, ''));
  }
}

function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

/*
function ModifCompte(mode, id) { // modes : edit | add
  if (mode == "add") {
    window.location.href = "entreprise/edit";
    localStorage.setItem("editEntrepriseMode", mode);
    console.log("Entering company creator")
  }
  else if (mode == "edit") {
    window.location.href = "entreprise/edit";
    localStorage.setItem("editEntrepriseMode", mode);
    localStorage.setItem("selectedEntrepriseID", id);
    console.log("Entering editor of company " + id)
  }
  else {
    console.log("Error : No mode selected");
  }
}


function FillInputsEntreprise(id) {

  fetch(apiUrl)
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      IDSelect = data[id].ID_entreprise;
      document.getElementById("name").value = data[id].nom_entreprise;
      document.getElementById("email").value = data[id].mail;
      document.getElementById("address").value = data[id].adresse;
      document.getElementById("website").value = data[id].Web;
      // document.getElementById("logo").file   = data[id].chemin_logo;
      // document.getElementById("banner").value = data[id].chemin_banniere;
      document.getElementById("collab").value = data[id].nb_collab;
      document.getElementById("creationdate").value = data[id].date_creation;
      // document.getElementById("avgage").value = data[id].nb_candidature;
      document.getElementById("revenue").value = data[id].CA;
      document.getElementById("description2").value = data[id].description_;
    });
}
*/


// Chercher entreprise
if (window.location.pathname == "/entreprise/index" || window.location.pathname == "/entreprise") {
  AddFilter("secteur", secteurs);
  AddFilter("ville", localite);
  AddFilter("note", note);
  AddMoreEntreprise(5);

  document.getElementById("form").addEventListener('change', function () {
    // Reset la page
    document.getElementById("sectioncontainer").innerHTML = "";
    entrepriseID = 0;

    apiUrl = 'https://bojob.fr/api/entreprises/read?'

    secteurFilter = document.getElementById("secteur").value;
    villeFilter = document.getElementById("ville").value;
    noteFilter = document.getElementById("note").value;

    if (noteFilter != "Pas de filtre") {
      if (noteFilter == "Décroissant") {

        apiUrl = "https://bojob.fr/api/entreprises/stat?";
      }
      else if (noteFilter == "Croissant")
        apiUrl = "https://bojob.fr/api/entreprises/statinv?";
    }
    if (secteurFilter != "Tous") {
      apiUrl += ("secteur=" + secteurFilter + "&");
    }
    if (villeFilter != "Toutes") {
      apiUrl += ("ville=" + villeFilter + "&");
    }
    if (villeFilter == "Toutes" && secteurFilter == "Tous" && noteFilter == "Pas de filtre") {
      apiUrl = 'https://bojob.fr/api/entreprises/read';
    }

    AddMoreEntreprise(5);

});
}
