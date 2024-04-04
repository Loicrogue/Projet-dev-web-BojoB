

document.getElementById("toggleButton").addEventListener("click", function (event) {
  event.preventDefault(); // Empêcher le rechargement de la page
  toggleMenu();
});

function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

//let entrepriseID = 0;
let userPerms = 2; // 0 = Etudiant, 1 = Pilote, 2 = Admin

let centres = ["Tous"];
let promos = ["Toutes"];
let user_type = ["Tous"];
// let nbpostul = ["Pas de filtre", "Croissant", "Décroissant"]
let IDSelect = 0;

let apiUrl = 'https://bojob.fr/api/comptes/read';

/*Changer de page*/
function Modifier() {
  window.location.href = "creer_modif_suppr_compte.php";
};

function Annuler() {
  window.location.href = "rechercher_compte.php";
};

let CompteID = 0;


function templateCompte(id, description, nom, prenom, mail, age, user) {
  //console.log("XXXXX", id);
  //console.log("XXXXX", user);

  return `
  <div class="part1_rechercher">
      <div class="sous_part1_rechercher">
          <img src="images/icons/pilote.png" alt="Pilote" width="40px" height="40px" id="pilote">
          <p id="nomPrenom">`+ nom + ` ` + prenom + `</p>
          
      </div>
      <div class="sous_part1_rechercher">
          <div>
              <img src="images/icons/logo.png" alt="Profil" id="profil">
          </div>

          <div class="sous_sous_part1_rechercher">
              <div class="part_mail">
                  <img src="images/icons/mail.png" alt="Mail" width="25px" height="25px" id="mail">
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
      <label for="description_rechercher`+ CompteID + `" class="labeldesc">Description</label>
      <textarea id="description_rechercher`+ CompteID + `" class="descrechercher" placeholder="` + description + `" rows="10" readonly></textarea>
  </div>
  <div class="part3_rechercher">
      <img src="images/icons/pencil.png" name=modif class="crayon" alt="Crayon" width="25px" height="25px" id="edit`+ id + `">
  </div>
  `;
}





function AddCompte() {
  //console.log(apiUrl);

  fetch(apiUrl)
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      const dest = document.getElementById("sectioncontainer2");
      const template = document.createElement("div");

      try {
        let type_user;
        let compteID = CompteID; // Stocker l'ID du compte actuel
        switch (parseInt(data[compteID].type_utilisateur)) {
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

        template.className = "cadre1 " + type_user;

        template.innerHTML = templateCompte(compteID, data[compteID].description_, data[compteID].nom, data[compteID].prenom, data[compteID].mail, data[compteID].age, type_user);
        dest.appendChild(template);
        Autorisation(type_user, compteID); // Appeler test avec l'ID du compte actuel
        CompteID++; // Incrémenter CompteID après l'ajout du compte

      } catch (error) {
        return;
      }
    });
}

function Autorisation(user, compteID) {
  if (user === "Admin" || user == "Pilote") {

    let boutonModif = document.getElementById("edit" + compteID); // Utiliser l'ID du compte actuel
    if (boutonModif) {
      boutonModif.style.display = 'none';
    }
  }
}


//let test = document.getElementById("profil");
//test.style.display = 'none';

function ModifCompte(mode, id) { // modes : edit | add
  if (mode == "add") {
    window.location.href = "/compte/edit";
    localStorage.setItem("editCompteMode", mode);
    console.log("Entering account creator")
  }
  else if (mode == "edit") {
    window.location.href = "/compte/edit";
    localStorage.setItem("editCompteMode", mode);
    localStorage.setItem("selectedCompteID", id);
    console.log("Entering editor of account " + id)
  }
  else {
    console.log("Error : No mode selected");
  }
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
          if (name == "centre") {
            table.push(data[i].nom_ville);
          }
          else if (name == "promo") {
            table.push([data[i].promo, data[i].ID_promo]);
          }
          else if (name == "comptes/getTypes") {
            table.push(data[i].type_utilisateur);
          }
        }
        console.log(table);

        let s = ""
        if (name == "centre") {
          for (let i = 0; i < table.length; i++) {
            s += `<option value="` + table[i] + `">` + table[i] + `</option>`;
          }
          document.getElementById(name).innerHTML = s;
        }
        else if (name == "promo") {
          s += `<option value="` + table[0] + `">` + table[0] + `</option>`;
          for (let i = 1; i < table.length; i++) {
            s += `<option value="` + table[i][1] + `">` + table[i][0] + `</option>`;
          }
          document.getElementById(name).innerHTML = s;
        }
        else {
          s += `<option value="` + table[0] + `">` + table[0] + `</option>`;
          for (let i = 1; i < table.length - 1; i++) {
            let type_user = "";
            switch (parseInt(table[i])) {
              case 0:
                type_user = "Étudiant";
                break;
              case 1:
                type_user = "Pilote";
                break;
              default:
                console.log("ca marche pas");
            }
            s += `<option value="` + table[i] + `">` + type_user + `</option>`;
          }
          document.getElementById("typeuser").innerHTML = s;
        }
      });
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
if (window.location.pathname == "/compte") {

  /*
    AddFilter("secteur", secteurs);
    AddFilter("ville", localite);
    AddFilter("note", note);
    */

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





function FillInputsCompte(id) {
  fetch(apiUrl)
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      CompteID = data[id].ID_utilisateur;
      document.getElementById("name").value = data[id].nom;
      document.getElementById("name2").value = data[id].prenom;
      document.getElementById("email").value = data[id].mail;
      document.getElementById("age").value = data[id].age;
      document.getElementById("typeCompte").value = data[id].type_utilisateur;
      // document.getElementById("").file   = data[id].;
      document.getElementById("mdp").value = data[id].Mot_de_passe;
      document.getElementById("description_modif").value = data[id].description_;
      document.getElementById("promotion").value = data[id].ID_promo;
    });
}



// Chercher entreprise TU DOIS VOIR ICI POUR LES FILTRES LOIC ET DEMANDE A ARNAUD OU MOI SI TU COMPREND PAS
if (window.location.pathname == "/compte/index" || window.location.pathname == "/compte") {
  localStorage.setItem("apiUrlComptes", apiUrl);
  console.log("reset to default : " + apiUrl)
  AddFilter("centre", centres);
  AddFilter("promo", promos);
  AddFilter("comptes/getTypes", user_type);
  AddMoreCompte(5);

  // cache par défaut tout les filtres sauf le type de compte
  document.getElementById("centre").className = "hidden";
  document.getElementById("promo").className = "hidden";
  document.getElementById("centrelabel").style.display = "none";
  document.getElementById("promolabel").style.display = "none";


  document.getElementById("form_recherche").addEventListener('change', function () {
    // Reset la page
    document.getElementById("sectioncontainer2").innerHTML = "";
    CompteID = 0;
    document.getElementById("centre").className = "hidden";
    document.getElementById("promo").className = "hidden";
    document.getElementById("centrelabel").style.display = "none";
    document.getElementById("promolabel").style.display = "none";

    apiUrl = 'https://bojob.fr/api/comptes/read?'

    centreFilter = document.getElementById("centre").value;
    promotionFilter = document.getElementById("promo").value;
    searchFilter = document.getElementById("searchInput").value;
    typeuserFilter = document.getElementById("typeuser").value;

    // Afficher les autres filtres si le type de compte est sélectionné
    if (typeuserFilter != "Tous") {
      document.getElementById("centre").className = "combobox";
      document.getElementById("promo").className = "combobox";
      document.getElementById("centrelabel").style.display = "flex";
      document.getElementById("promolabel").style.display = "flex";
    }
    // Application des filtres à l'URL de la requête d'API
    if (typeuserFilter != "Tous") {
      apiUrl += ("type_utilisateur=" + typeuserFilter + "&");
    }
    if (centreFilter != "Tous") {
      apiUrl += ("ville=" + centreFilter + "&");
    }
    if (promotionFilter != "Toutes") {
      apiUrl += ("ID_promo=" + promotionFilter + "&");
    }
    if (searchFilter != "") {
      apiUrl += ("nom=" + searchFilter + "&");
    }
    if (centreFilter == "Tous" && promotionFilter == "Toutes" && searchFilter == "" && typeuserFilter == "Tous") {
      apiUrl = 'https://bojob.fr/api/comptes/read';
    }
    // Stocke l'URL de la requête API pour le transmettre à la page d'édition 
    localStorage.setItem("apiUrlComptes", apiUrl);
    // console.log("changed with filters : " + apiUrl);
    AddMoreCompte(5);



  });
}



// Modifier / Créer entreprise
else if (window.location.pathname == "/compte/edit") {
  console.log("mode : " + localStorage.getItem("editCompteMode") + " selected : " + localStorage.getItem("selectedEntrepriseID"))

  apiUrl = localStorage.getItem("apiUrlComptes");
  console.log("loaded : " + localStorage.getItem("apiUrlComptes"));

  if (localStorage.getItem("editCompteMode") == "edit") {
    document.getElementById("edittitle").textContent = "Modifier un compte";
    FillInputsCompte(localStorage.getItem("selectedCompteID"));
  }
  else
    document.getElementById("edittitle").textContent = "Créer un compte";

  const form = document.querySelector("#form_modif");
  // moi

  document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    if (localStorage.getItem("editCompteMode") == "edit") {
      form.addEventListener("submit", function (event) {
        event.preventDefault();

        const type_utilisateur = form.querySelector("select[name='type_utilisateur']").value;
        const nom = form.querySelector("input[name='nom']").value;
        const prenom = form.querySelector("input[name='prenom']").value;
        const age = form.querySelector("input[name='age']").value;
        const mail = form.querySelector("input[type='email']").value;
        const password = form.querySelector("input[type='password']").value;
        const description_ = form.querySelector("textarea[name='description_']").value;
        const cheminImg = "random";
        //const promo = form.querySelector("input[name='promo']").value;
        const ID_promo = form.querySelector("input[name='promotion']").value;
        const ID_utilisateur = CompteID;//IDSelect;
        // console.log("aaaaa :", type_utilisateur);
        //console.log(type_utilisateur, age, nom, description_);
        console.log(age);
        //alert(login, password);      
        sendData(ID_utilisateur, type_utilisateur, nom, prenom, age, password, mail, description_, cheminImg, ID_promo);
      });
    }
    document.getElementById("annuler").addEventListener("click", (event) => {
      console.log("annuler");
      window.location.href = "/compte";
    });


    document.getElementById("supprimer").addEventListener("click", (event) => {

      if (window.confirm("Voulez-vous vraiment supprimer cette entreprise ?")) {
        supprimer();
        window.location.href = "/compte";
        // console.log("AAAAAAAAAAAAA", CompteID);
      }
    }
    );
  });



  // moi



  //modif mais juste apres
  function sendData(ID_utilisateur, type_utilisateur, nom, prenom, age, password, mail, description_, cheminImg, ID_promo) {
    //console.log("mon bb : ", age);
    try {
      //console.log("post");
      fetch("https://bojob.fr/api/comptes/updateEtudiant", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({

          ID_utilisateur: ID_utilisateur,
          type_utilisateur: type_utilisateur,
          nom: nom,
          prenom: prenom,
          age: age,
          password: password,
          mail: mail,
          description_: description_,
          cheminImg: cheminImg,
          ID_promo: ID_promo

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

          window.location.replace("/compte");
        })

    } catch (e) {
      console.error(e);
    }
  }

}

// ajout entreprise


document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("form");

  if (localStorage.getItem("editCompteMode") == "add") {

    form.addEventListener("submit", function (event) {
      event.preventDefault();

      const type_utilisateur = form.querySelector("select[name='type_utilisateur']").value;
      const nom = form.querySelector("input[name='nom']").value;
      const prenom = form.querySelector("input[name='prenom']").value;
      const age = form.querySelector("input[name='age']").value;
      const mail = form.querySelector("input[type='email']").value;
      const password = form.querySelector("input[type='password']").value;
      const description_ = form.querySelector("textarea[name='description_']").value;
      const cheminImg = "testrandom.jpg";
      const login = "random ta capte";
      const ID_promo = form.querySelector("input[name='promotion']").value;

      let apiUrlCreate;

      if (type_utilisateur == 0) {
        apiUrlCreate = "https://bojob.fr/api/comptes/createEtudiant"
      }
      else if (type_utilisateur == 1) {
        apiUrlCreate = "https://bojob.fr/api/comptes/createPilote"
      }

      create(apiUrlCreate, login, type_utilisateur, nom, prenom, age, password, mail, description_, cheminImg, ID_promo);
    });
  }
});


function create(apiUrlCreate, login, type_utilisateur, nom, prenom, age, password, mail, description_, cheminImg, ID_promo) {

  try {
    console.log("bbbb", apiUrlCreate);
    fetch(apiUrlCreate, {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({

        type_utilisateur: type_utilisateur,
        login: login,
        nom: nom,
        prenom: prenom,
        age: age,
        password: password,
        mail: mail,
        description_: description_,
        cheminImg: cheminImg,
        ID_promo: ID_promo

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

        window.location.href = "/compte";
      })

  } catch (e) {
    console.error(e);
  }
}



function supprimer() {
  try {
    console.log("yayaya");
    fetch("https://bojob.fr/api/comptes/delete", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({
        ID_utilisateur: CompteID
      }),
    })
      .then(response => {
        //console.log(response);
        if (!response.ok) {
          throw new Error(`Erreur: ${response.status}`);
        }
        return response.text(); // Retourne la promesse du texte de la réponse
      })
      .then(text => {
        window.location.href = "/compte";
        //console.log(text); // Affiche le texte reçu de la réponse

      });
  } catch (error) {
    console.error('Erreur:', error);
  }
}
