let entrepriseID = 0;
let userPerms = 2; // 0 = Etudiant, 1 = Pilote, 2 = Admin

let secteurs = ["Tous", "Informatique", "BTP", "Marketing"];
let localite = ["Toutes", "Marseille", "Aix-en-Provence", "Paris"];
let note = ["Pas de filtre", "Croissant", "Décroissant"];
let nbpostul = ["Pas de filtre", "Croissant", "Décroissant"]

function test() {
  alert("pouet");
}

function AddStars(note, id) {
  const dest = document.getElementById("stars" + (id));
  const template = document.createElement("div");
  if (note == 0) {
    template.innerHTML = '<img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star">';
  }
  else if (note == 1) {
    template.innerHTML = '<img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star">';
  }
  else if (note == 2) {
    template.innerHTML = '<img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star">';
  }
  else if (note == 3) {
    template.innerHTML = '<img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star">';
  }
  else if (note == 4) {
    template.innerHTML = '<img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star">';
  }
  else if (note == 5) {
    template.innerHTML = '<img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star">';
  }

  dest.appendChild(template);
}

function templateEntreprise(icon, banner, name, mail, address, city, website, description, nbCollab, creationDate, nbCandidats, revenue, id) {
  return `
  <div class="alignelements">
    <img src="images/`+ icon + `.png" class="borderedicon">
    <h3 class="sectiontitle">`+ name + `</h3>
  </div>
  <img src="images/`+ banner + `.png" class="pc borderedimg">
  <div class="stars" id="stars`+ id + `">
  </div>
  <div class="imgTxt">
    <img src="images/mail.png" class="star">
    <p class="mediumtext">`+ mail + `</p>
  </div>
  <div class="imgTxt">
    <img src="images/building.png" class="star">
    <div class="adress">
      <p class="mediumtext">`+ address + `\n</p>
      <p class="mediumtext">`+ city + `</p>
    </div>
  </div>
  <div class="imgTxt">
    <img src="images/internet.png" class="star">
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
  <img src="images/pencil.png" class="icon" id="edit`+ id + `">
  `;
}

function AddEntreprise() {

  const apiUrl = 'https://bojob.ani-bankai.fun/API_projet/API/entreprises/read';

  fetch(apiUrl)
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      const dest = document.getElementById("sectioncontainer");
      const template = document.createElement("section");
      template.setAttribute("id", "entreprise" + entrepriseID)

      template.innerHTML = templateEntreprise(data[entrepriseID].chemin_logo, data[entrepriseID].chemin_banniere, data[entrepriseID].nom_entreprise, data[entrepriseID].mail, data[entrepriseID].adresse, data[entrepriseID].nom_ville, data[entrepriseID].Web, data[entrepriseID].description_, data[entrepriseID].nb_collab, data[entrepriseID].date_creation, data[entrepriseID].nb_candidature, data[entrepriseID].CA, entrepriseID);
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

function AddFilter(name, display, table) {
  const dest = document.getElementById("filters");
  const template = document.createElement("div");
  template.setAttribute("class", "filter")
  template.innerHTML = `
        <label name="`+ name + `">` + display + `</label>
        <select name="`+ name + `" id="` + name + `" class="combobox">
        </select>
  `;
  let s = ""
  for (let i = 0; i < table.length; i++) {
    s += `<option value="` + table[i] + `">` + table[i] + `</option>`;
  }
  dest.appendChild(template);
  document.getElementById(name).innerHTML = s;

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


  // console.log(e.target);  // to get the element
  // console.log(e.target.id);  // to get the element tag name alone
}

function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

function ModifEntreprise(mode, id) {
  if (mode == "add") {
    window.location.href = "editEntreprise.html";
    localStorage.setItem("editEntrepriseMode", mode);
    console.log("Entering company creator")
  }
  else if (mode == "edit") {
    window.location.href = "editEntreprise.html";
    localStorage.setItem("editEntrepriseMode", mode);
    localStorage.setItem("selectedEntrepriseID", id);
    console.log("Entering editor of company " + id)
  }
  else {
    console.log("Error : No mode selected");
  }
}


if (window.location.pathname == "/Projet-dev-web/entreprise.html") {
  AddFilter("secteur", "Secteur", secteurs);
  AddFilter("localite", "Localité", localite);
  AddFilter("note", "Note", note);
  AddFilter("nbpostul", "Candidats", nbpostul);
  AddMoreEntreprise(5);

}
else if (window.location.pathname == "/Projet-dev-web/editEntreprise.html") {
  console.log("mode : " + localStorage.getItem("editEntrepriseMode") + " selected : " + localStorage.getItem("selectedEntrepriseID"))
  if (localStorage.getItem("editEntrepriseMode") == "edit")
    document.getElementById("edittitle").textContent = "Modifier une entreprise";
  else
    document.getElementById("edittitle").textContent = "Créer une entreprise";
}


