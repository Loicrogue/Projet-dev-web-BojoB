

function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

//let entrepriseID = 0;
let userPerms = 2; // 0 = Etudiant, 1 = Pilote, 2 = Admin
/*
let secteurs = ["Tous"];
let localite = ["Toutes"];
let note = ["Pas de filtre", "Croissant", "Décroissant"];
let nbpostul = ["Pas de filtre", "Croissant", "Décroissant"]
let IDSelect = 0;
*/
let apiUrl = '/Projet_/Projet-dev-web/api/pilotes/read';

/*Changer de page*/
function Modifier() {
  window.location.href = "creer_modif_suppr_compte.php";
};

function Annuler() {
  window.location.href = "rechercher_compte.php";
};

let CompteID = 0;
/*
function Ajouter() {
  const dest = document.getElementById("sectioncontainer2");
  const template = document.createElement("div");
  template.className = "cadre1";
  template.id = CompteID;
  template.innerHTML = templateCompte(CompteID, "test", "test", "tesaat", "@tamere", 422, 'je suis un user');
  dest.appendChild(template);
  CompteID++;
};*/

function templateCompte(description, nom, prenom, mail, age, user) {
  return `
  <div class="part1_rechercher">
      <div class="sous_part1_rechercher">
          <img src="images/pilote.png" alt="Pilote" width="40px" height="40px" id="pilote">
          <p id="nomPrenom">`+ nom + ` ` + prenom + `</p>
          <img src="images/crayon.png" alt="Crayon" width="25px" height="25px" id="crayon1" onclick="Modifier()">
      </div>
      <div class="sous_part1_rechercher">
          <div>
              <img src="images/profil.png" alt="Profil" id="profil">
          </div>

          <div class="sous_sous_part1_rechercher">
              <div class="part_mail">
                  <img src="images/mail.png" alt="Mail" width="25px" height="25px" id="mail">
                  <p>Mail : `+ mail + `</p>
              </div>
              <div>
                  <p> Age : `+ parseInt(age) + `</p>
              </div>
              <div>
                  <p>Type d'utilisateur : `+ user + `</p>
              </div>
          </div>
      </div>
  </div>
  <div class="part2_rechercher">
      <label for="description_rechercher">Description</label>
      <textarea id="description_rechercher" placeholder="`+ description + `" rows="10" readonly></textarea>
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
      //console.log(data);
      const dest = document.getElementById("sectioncontainer2");
      const template = document.createElement("div");
      template.className = "cadre1";
      //template.setAttribute("id", "entreprise" + CreateID);

      try {
        let type_user;

        switch (parseInt(data[CompteID].type_utilisateur)) {

          case 0:
            type_user = "Etudiant";
            break;

          case 1:
            type_user = "Pilote";
            break;

          case 2:
            type_user = "Admin";
            break;

          default:
            console.log("ca marche pas");
        }

        template.innerHTML = templateCompte(data[CompteID].description_, data[CompteID].nom, data[CompteID].prenom, data[CompteID].mail, data[CompteID].age, type_user);
        //template.innerHTML = templateEntreprise(data[entrepriseID].chemin_logo, data[entrepriseID].chemin_banniere, data[entrepriseID].nom_entreprise, data[entrepriseID].mail, data[entrepriseID].adresse, data[entrepriseID].nom_ville, data[entrepriseID].Web, data[entrepriseID].description_, data[entrepriseID].nb_collab, data[entrepriseID].date_creation, data[entrepriseID].nb_candidature, data[entrepriseID].CA, entrepriseID);
       
        dest.appendChild(template);
        CheckPerms(CompteID);
        CompteID++;

      } catch (error) {
        return;
      }

    });
}


function AddMoreCompte(nb) {
  for (let i = 0; i < nb; i++) {
    AddCompte();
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

function CheckPerms(CompteID) {
  switch (userPerms) {
    case 0: // Etudiant 
      //document.getElementById("edit" + CompteID).className = "hidden";
      //document.getElementById("addbtn").className = "hidden";
      break;
    case 1: // Pilote
      //document.getElementById("edit" + CompteID).className = "hidden";
      //document.getElementById("addbtn").className = "hidden";
      break;
    case 2: // Admin
      //document.getElementById("edit" + CompteID).className = "icon";
      //document.getElementById("addbtn").className = "addbtn";
      break;
    
    default:
      return;
  }
}


// Chercher entreprise
if (window.location.pathname == "http://localhost/Projet_/Projet-dev-web/rechercher_compte.php?" || window.location.pathname == "http://localhost/Projet_/Projet-dev-web/rechercher_compte.php?") {

  /*
    AddFilter("secteur", secteurs);
    AddFilter("ville", localite);
    AddFilter("note", note);
    */
  AddMoreCompte(5);
  /*
    document.getElementById("form").addEventListener('change', function () {
      // Reset la page
      document.getElementById("sectioncontainer2").innerHTML = "";
      //entrepriseID = 0;
  
      /*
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
      }*/

  //AddMoreEntreprise(5);

};

// MODIFICATION ENTREPRISE A CHANGER DE FICHER LORS DU MERGE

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
*/


window.onclick = e => {
  const regexEdit = /edit\d/;
  if (regexEdit.test(e.target.id)) {
    ModifCompte("edit", e.target.id.replace(/^\D+/g, ''));
  }
}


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



function FillInputsCompte(id) {

  fetch(apiUrl)
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      CompteID = data[id].ID_entreprise;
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



// Modifier / Créer entreprise
else if (window.location.pathname == "/entreprise/edit") {
  console.log("mode : " + localStorage.getItem("editEntrepriseMode") + " selected : " + localStorage.getItem("selectedEntrepriseID"))

  if (localStorage.getItem("editCompteMode") == "edit") {
    document.getElementById("edittitle").textContent = "Modifier une entreprise";
    FillInputsEntreprise(localStorage.getItem("selectedEntrepriseID"));
  }
  else
    document.getElementById("edittitle").textContent = "Créer une entreprise";

  const form = document.querySelector("#form_modif");
  // moi

  document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    /*
    form.addEventListener("submit", function (event) {
      event.preventDefault(); // Empêche l'envoi du formulaire par défaut

      //const ID = localStorage.getItem("selectedEntrepriseID");

      const nom = form.querySelector("input[name='Nom']").value;
      const mail = form.querySelector("input[type='email']").value;
      const adresse = form.querySelector("input[name='adresse']").value;
      const site = form.querySelector("input[name='site']").value;
      //const logo = form.querySelector("input[name='logo']").value;
      //const banniere = form.querySelector("input[name='banniere']").value;
      const collaborateurs = form.querySelector("input[name='collaborateur']").value;
      const creation = form.querySelector("input[name='creation']").value;
      const CA = form.querySelector("input[name='CA']").value;
      const description = form.querySelector("textarea[name='description']").value;

      const ID_entreprise = IDSelect;
      // Vous pouvez maintenant utiliser les valeurs d'email et de mot de passe pour effectuer des actions, comme l'envoi à un serveur via une requête AJAX, par exemple
      //console.log(nom, email, CA, description);

      //alert(login, password);
      sendData(ID_entreprise, nom, mail, adresse, site, collaborateurs, creation, CA, description);
    });*/
  });







  // moi



  /* //modif mais juste apres
  function sendData(ID_entreprise, nom, mail, adresse, site, collaborateurs, creation, CA, description) {

    try {
      //console.log("post");
      fetch("/api/entreprises/update", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          ID_entreprise: ID_entreprise,
          nom: nom,
          mail: mail,
          adresse: adresse,
          site: site,
          collaborateurs: collaborateurs,
          creation: creation,
          CA: CA,
          description: description

        }),
      })
        .then(response => {
          console.log(response);
          if (!response.ok) {
            throw new Error(`Erreur: ${response.status}`);
          }
          return response.text(); // Retourne la promesse du texte de la réponse
        })
        .then(text => {
          console.log(text); // Affiche le texte reçu de la réponse
          window.location.replace("/entreprise");
          /*
          if (text === "true") {
              window.location.replace("http://localhost/Projet_/Projet-dev-web/Entreprise.php");
          }
          else {
              console.log("La réponse n'est pas true.");
          }
        })


      //window.location.href = "entreprise.html";
    } catch (e) {
      console.error(e);
    }
  }
*/

  // pas important pour le moment

  // Take over form submission
  document.getElementById("annuler").addEventListener("click", (event) => {
    console.log("annuler");
    window.location.href = "/entreprise";
  });

  // Take over form submission
  document.getElementById("supprimer").addEventListener("click", (event) => {

    if (window.confirm("Voulez-vous vraiment supprimer cette entreprise ?")) {
      console.log("supprimer");
      window.location.href = "/entreprise";
    }

  });
}

