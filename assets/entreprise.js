let entrepriseID = 0;
let userPerms = 2; // 0 = Etudiant, 1 = Pilote, 2 = Admin

let secteurs = ["Tous"];
let localite = ["Toutes"];
let note = ["Pas de filtre", "Croissant", "Décroissant"];
let nbpostul = ["Pas de filtre", "Croissant", "Décroissant"]
let IDSelect = 0;

let apiUrl = 'https://bojob.fr/api/entreprises/read';

function test() {
  alert("pouet");
}

function AddStars(note, id) {
  const dest = document.getElementById("stars" + (id));
  const template = document.createElement("div");
  if (note == 0) {
    template.innerHTML = '<img draggable="false" src="/images/icons/empty_star.png" class="star"  alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star">';
  }
  else if (note == 1) {
    template.innerHTML = '<img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star">';
  }
  else if (note == 2) {
    template.innerHTML = '<img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star">';
  }
  else if (note == 3) {
    template.innerHTML = '<img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star">';
  }
  else if (note == 4) {
    template.innerHTML = '<img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/empty_star.png" class="star" alt="empty_star">';
  }
  else if (note == 5) {
    template.innerHTML = '<img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="star" alt="full_star">';
  }

  dest.appendChild(template);
}

function templateEntreprise(icon, banner, name, mail, address, city, website, description, nbCollab, creationDate, nbCandidats, revenue, id) {
  return `
  <div class="alignelements">
    <img src="`+ icon + `" draggable="false" class="borderedicon" alt="logo" onerror="this.onerror=null;this.src='/images/logos/cesi.webp';">
    <h3 class="sectiontitle">`+ name + `</h3>
  </div>
  <img src="`+ banner + `" draggable="false" class="pc borderedimg" alt="bannière" onerror="this.onerror=null;this.src='/images/banners/cesi_Lyon.webp';">
  <div class="stars" id="stars`+ id + `">
  </div>
  <div class="imgTxt">
    <img src="/images/icons/mail.png" draggable="false" class="star" alt="mail">
    <p class="mediumtext">`+ mail + `</p>
  </div>
  <div class="imgTxt">
    <img src="/images/icons/building.png" draggable="false" class="star" alt="building">
    <div class="adress">
      <p class="mediumtext">`+ address + `\n</p>
      <p class="mediumtext">`+ city + `</p>
    </div>
  </div>
  <div class="imgTxt">
    <img src="/images/icons/internet.png" draggable="false" class="star" alt="internet">
    <p class="mediumtext">` + website + `</p>
  </div>
  <div class="description">
    <h3 class="descriptiontitle">Description</h3>
    <p>` + description + `</p>
  </div>
  <div class="stats">
    <div class="stat">
      <h3>Collaborateurs</h3>
      <p>` + nbCollab + `</p>
    </div>
    <div class="stat">
      <h3>Année de création</h3>
      <p>` + creationDate + `</p>
    </div>
    <div class="stat">
      <h3>Nb Candidats</h3>
      <p>` + nbCandidats + `</p>
    </div>
    <div class="stat">
      <h3>Chiffre d'affaires</h3>
      <p>` + revenue + `€</p>
    </div>
  </div>
  <img src="/images/icons/pencil.png" draggable="false" class="icon" id="edit`+ id + `" alt="pencil">
  `;
}

function AddEntreprise() {

  fetch(apiUrl)
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      const dest = document.getElementById("sectioncontainer");
      const template = document.createElement("section");
      template.setAttribute("id", "entreprise" + entrepriseID);

      logo = "";

      try {
        template.innerHTML = templateEntreprise(data[entrepriseID].chemin_logo, data[entrepriseID].chemin_banniere, data[entrepriseID].nom_entreprise, data[entrepriseID].mail, data[entrepriseID].adresse, data[entrepriseID].nom_ville, data[entrepriseID].Web, data[entrepriseID].description_, data[entrepriseID].nb_collab, data[entrepriseID].date_creation, data[entrepriseID].nb_candidature, data[entrepriseID].CA, entrepriseID);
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

function AddMoreEntreprise(nb) {
  for (let i = 0; i < nb; i++) {
    AddEntreprise();
  }
}

async function AddFilter(name, table) {

  if (name != "note") {
    const url = "https://bojob.fr/api/" + name;

    const response = await fetch(url);
    const data = await response.json();

    let s = ""

    s += `<option value="` + table[0] + `">` + table[0] + `</option>`;
    for (let i = 0; i < data.length; i++) {
      if (name == "secteur") {
        s += `<option value="` + data[i].activite + `">` + data[i].activite + `</option>`;
      }
      else if (name == "ville") {
        s += `<option value="` + data[i].nom_ville + `">` + data[i].nom_ville + `</option>`;
      }
    }
    
    document.getElementById(name).innerHTML = s;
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
  if (e.target.id == "Stats") {
    window.location.href = "entreprise/stats"
  }


  // console.log(e.target);  // to get the element
  // console.log(e.target.id);  // to get the element tag name alone
}

document.getElementById("toggleButton").addEventListener("click", function(event) {
  event.preventDefault(); // Empêcher le rechargement de la page
  toggleMenu();
});

function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

function ModifEntreprise(mode, id) { // modes : edit | add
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
  
  console.log(apiUrl);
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

      let j = id;

      setTimeout(function () {
        document.getElementById("ville").value = data[j].ID_ville;

        document.getElementById("secteur").value = data[j].ID_secteur;
      }, 30);
    });
}

// Chercher entreprise
if (window.location.pathname == "/entreprise/index" || window.location.pathname == "/entreprise") {
  AddFilter("secteur", secteurs);
  AddFilter("ville", localite);
  AddFilter("note", note);

  AddMoreEntreprise(5);

  localStorage.setItem("apiUrlEntreprise", apiUrl);

  document.getElementById("form").addEventListener('change', function () {
    // Reset la page
    document.getElementById("sectioncontainer").innerHTML = "";
    entrepriseID = 0;

    apiUrl = 'https://bojob.fr/api/entreprises/read?'

    secteurFilter = document.getElementById("secteur").value;
    villeFilter = document.getElementById("ville").value;
    noteFilter = document.getElementById("note").value;
    searchFilter = document.getElementById("searchInput").value;

    if (noteFilter != "Pas de filtre") {
      if (noteFilter == "Décroissant") {

        apiUrl = "https://bojob.fr/api/entreprises/bynote?";
      }
      else if (noteFilter == "Croissant")
        apiUrl = "https://bojob.fr/api/entreprises/bynotedesc?";
    }
    if (secteurFilter != "Tous") {
      apiUrl += ("secteur=" + secteurFilter + "&");
    }
    if (villeFilter != "Toutes") {
      apiUrl += ("ville=" + villeFilter + "&");
    }
    if (searchFilter != "") {
      apiUrl += ("nom=" + searchFilter + "&");
    }
    if (villeFilter == "Toutes" && secteurFilter == "Tous" && noteFilter == "Pas de filtre" && searchFilter == "") {
      apiUrl = 'https://bojob.fr/api/entreprises/read';
    }
    localStorage.setItem("apiUrlEntreprise", apiUrl);
    console.log(apiUrl);
    AddMoreEntreprise(5);

  });

}
// Modifier / Créer entreprise
else if (window.location.pathname == "/entreprise/edit") {
  console.log("mode : " + localStorage.getItem("editEntrepriseMode") + " selected : " + localStorage.getItem("selectedEntrepriseID"))

  AddFilter('ville', localite);
  AddFilter('secteur', secteurs);

  apiUrl = localStorage.getItem("apiUrlEntreprise");

  // console.log(apiUrl)

  if (localStorage.getItem("editEntrepriseMode") == "edit") {
    document.getElementById("edittitle").textContent = "Modifier une entreprise";
    FillInputsEntreprise(localStorage.getItem("selectedEntrepriseID"));
    document.getElementById("eval").className="hidden";
    document.getElementById("evallabel").className="hidden";
  }
  else {
    document.getElementById("edittitle").textContent = "Créer une entreprise";
    document.getElementById("eval").className="editinput";
    document.getElementById("evallabel").className="";
  }

  const form = document.querySelector("#form_modif");
  
  // moi

  document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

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
      const ID_ville = form.querySelector("select[name='ville']").value;
      const ID_secteur = form.querySelector("select[name='secteur']").value;
      const note = form.querySelector("input[name='note']").value;

      const ID_entreprise = IDSelect;
      // Vous pouvez maintenant utiliser les valeurs d'email et de mot de passe pour effectuer des actions, comme l'envoi à un serveur via une requête AJAX, par exemple
      //console.log(nom, email, CA, description);

      //alert(login, password);
      sendData(ID_entreprise, nom, mail, adresse, site, collaborateurs, creation, CA, description, ID_ville, ID_secteur, note);
    });
  });

  // moi

  function sendData(ID_entreprise, nom, mail, adresse, site, collaborateurs, creation, CA, description, ID_ville, ID_secteur, note) {
    let aurl = "";
    if (localStorage.getItem("editEntrepriseMode") == "edit") {
      aurl = "/api/entreprises/update";
    } else {
      aurl = "/api/entreprises/create";
    }
    try {
      //console.log("post");
      fetch(aurl, {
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
          description: description,
          ID_ville: ID_ville,
          ID_secteur: ID_secteur,
          note: note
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
        })
    } catch (e) {
      console.error(e);
    }
  }

  // Take over form submission
  document.getElementById("annuler").addEventListener("click", (event) => {
    console.log("annuler");
    window.location.href = "/entreprise";
  });

  // Take over form submission
  document.getElementById("supprimer").addEventListener("click", (event) => {

    if (window.confirm("Voulez-vous vraiment supprimer cette entreprise ?")) {
      try {
        //console.log("post");
        fetch("/api/entreprises/delete", {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({
            ID_entreprise: IDSelect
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
            //console.log(text); // Affiche le texte reçu de la réponse

          });
      } catch (error) {
        console.error('Erreur:', error);
      }
    }
    window.location.href = "/entreprise";
  })
}
