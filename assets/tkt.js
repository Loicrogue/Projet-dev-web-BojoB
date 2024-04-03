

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
  let apiUrl = '/Projet_/Projet-dev-web/api/comptes/read';
  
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
            <img src="images/pilote.png" alt="Pilote" width="40px" height="40px" id="pilote">
            <p id="nomPrenom">`+ nom + ` ` + prenom + `</p>
            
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
        <img src="images/crayon.png" name=modif class="crayon" alt="Crayon" width="25px" height="25px" id="edit`+ id + `">
    </div>
    `;
  }
  
  
  
  
  
  function AddCompte() {
    fetch(apiUrl)
      .then((response) => {
        return response.json();
      })
      .then((data) => {
        const dest = document.getElementById("sectioncontainer2");
        const template = document.createElement("div");
        template.className = "cadre1";
  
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
      window.location.href = "/Projet_/Projet-dev-web/creer_modif_suppr_compte.php";
      localStorage.setItem("editCompteMode", mode);
      console.log("Entering account creator")
    }
    else if (mode == "edit") {
      window.location.href = "/Projet_/Projet-dev-web/creer_modif_suppr_compte.php";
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
  
  
  /*function AddFilter(name, table) {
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
  
  }*/
  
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

  /*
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
        }
  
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
      });
  }
  
  
  
  // Chercher entreprise TU DOIS VOIR ICI POUR LES FILTRES LOIC ET DEMANDE A ARNAUD OU MOI SI TU COMPREND PAS
  if (window.location.pathname == "/entreprise/index" || window.location.pathname == "/entreprise") {
    AddFilter("secteur", secteurs);
    AddFilter("ville", localite);
    AddFilter("note", note);
    AddMoreEntreprise(5);
  
  
    document.getElementById("form").addEventListener('change', function () {
      // Reset la page
      /*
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
      }*/
  
      AddMoreEntreprise(5);
  
    });
  }
  
  
  
  // Modifier / Créer entreprise
  else if (window.location.pathname == "/Projet_/Projet-dev-web/creer_modif_suppr_compte.php") {
    console.log("mode : " + localStorage.getItem("editCompteMode") + " selected : " + localStorage.getItem("selectedEntrepriseID"))
  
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
  
  
      form.addEventListener("submit", function (event) {
        event.preventDefault();
  
        const type_utilisateur = form.querySelector("input[name='type_utilisateur']").value;
        const nom = form.querySelector("input[name='nom']").value;
        const prenom = form.querySelector("input[name='prenom']").value;
        const age = form.querySelector("input[name='age']").value;
        const mail = form.querySelector("input[type='email']").value;
        const password = form.querySelector("input[type='password']").value;
        const description_ = form.querySelector("textarea[name='description_']").value;
        const cheminImg = form.querySelector("input[name='photo']").value;
        //const promo = form.querySelector("input[name='promo']").value;
        const ID_promo = 2;
        const ID_utilisateur = CompteID;//IDSelect;
        console.log("aaaaa :", type_utilisateur);
        //console.log(type_utilisateur, age, nom, description_);
  
        //alert(login, password);      
        sendData(ID_utilisateur, type_utilisateur, nom, prenom, age, password, mail, description_, cheminImg, ID_promo);
      });
  
      document.getElementById("annuler").addEventListener("click", (event) => {
        console.log("annuler");
        window.location.href = "/Projet_/Projet-dev-web/rechercher_compte.php";
      });
      
      
      
      document.getElementById("supprimer").addEventListener("click", (event) => {
      
        if (window.confirm("Voulez-vous vraiment supprimer cette entreprise ?")) {
          supprimer();
          console.log("AAAAAAAAAAAAA", CompteID);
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
        fetch("/Projet_/Projet-dev-web/api/comptes/updateEtudiant", {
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
  
            //window.location.replace("/Projet_/Projet-dev-web/rechercher_compte.php");
          })
  
      } catch (e) {
        console.error(e);
      }
    }
  
  }
  
  AddMoreCompte(5);
  
  // ajout entreprise
  
  
  document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
  
    if (localStorage.getItem("editCompteMode") == "add") {
  
      form.addEventListener("submit", function (event) {
        event.preventDefault();
  
        const type_utilisateur = form.querySelector("input[name='type_utilisateur']").value;
        const nom = form.querySelector("input[name='nom']").value;
        const prenom = form.querySelector("input[name='prenom']").value;
        const age = form.querySelector("input[name='age']").value;
        const mail = form.querySelector("input[type='email']").value;
        const password = form.querySelector("input[type='password']").value;
        const description_ = form.querySelector("textarea[name='description_']").value;
        const cheminImg = "testrandom.jpg";
        const login = "random ta capte";
        const ID_promo = 2;
  
        let apiUrlCreate;
  
        if (type_utilisateur == 0) {
          apiUrlCreate = "/Projet_/Projet-dev-web/api/comptes/createEtudiant"
        }
        else if (type_utilisateur == 1) {
          apiUrlCreate = "/Projet_/Projet-dev-web/api/comptes/createPilote"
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
  
          //window.location.replace("/Projet_/Projet-dev-web/rechercher_compte.php");
        })
  
    } catch (e) {
      console.error(e);
    }
  }
  
  
  
  function supprimer() {
    try {
      console.log("yayaya");
      fetch("http://localhost/Projet_/Projet-dev-web/api/comptes/delete", {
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
          //window.location.href = "/Projet_/Projet-dev-web/rechercher_compte.php";
          return response.text(); // Retourne la promesse du texte de la réponse
        })
        .then(text => {
          //console.log(text); // Affiche le texte reçu de la réponse
  
        });
    } catch (error) {
      console.error('Erreur:', error);
    }
  }
  