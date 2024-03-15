let entrepriseID = 0;
let userPerms = 2; // 0 = Etudiant, 1 = Pilote, 2 = Admin

function test() {
  alert("pouet");
}

function AddStars(note, id) {
  const dest = document.getElementById("stars" + (id));
  const template = document.createElement("div");
  if (note == 0) {
    template.innerHTML = '<img src="images/empty_star.png" class="star"><img src="images/empty_star.png" class="star"><img src="images/empty_star.png" class="star"><img src="images/empty_star.png" class="star"><img src="images/empty_star.png" class="star">';
  }
  else if (note == 1) {
    template.innerHTML = '<img src="images/star.png" class="star"><img src="images/empty_star.png" class="star"><img src="images/empty_star.png" class="star"><img src="images/empty_star.png" class="star"><img src="images/empty_star.png" class="star">';
  }
  else if (note == 2) {
    template.innerHTML = '<img src="images/star.png" class="star"><img src="images/star.png" class="star"><img src="images/empty_star.png" class="star"><img src="images/empty_star.png" class="star"><img src="images/empty_star.png" class="star">';
  }
  else if (note == 3) {
    template.innerHTML = '<img src="images/star.png" class="star"><img src="images/star.png" class="star"><img src="images/star.png" class="star"><img src="images/empty_star.png" class="star"><img src="images/empty_star.png" class="star">';
  }
  else if (note == 4) {
    template.innerHTML = '<img src="images/star.png" class="star"><img src="images/star.png" class="star"><img src="images/star.png" class="star"><img src="images/star.png" class="star"><img src="images/empty_star.png" class="star">';
  }
  else if (note == 5) {
    template.innerHTML = '<img src="images/star.png" class="star"><img src="images/star.png" class="star"><img src="images/star.png" class="star"><img src="images/star.png" class="star"><img src="images/star.png" class="star">';
  }

  dest.appendChild(template);
}

function templateEntreprise(icon, name, mail, address, city, website, description, nbCollab, creationDate, avgAge, revenue) {
  return `
  <div class="alignelements">
    <img src="images/`+ icon + `.png" class="borderedicon">
    <h3 class="sectiontitle">`+ name + `</h3>
  </div>
  <img src="images/cesi_Lyon.png" class="pc borderedimg">
  <div class="stars" id="stars`+ entrepriseID + `">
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
      <h3>Age moyen</h3>
      <p>` + avgAge + ` Ans</p>
    </div>
    <div class="stat">
      <h3>Chiffre d'affaires</h3>
      <p>` + revenue + `€</p>
    </div>
  </div>
  <img src="images/pencil.png" class="icon" id="edit`+ entrepriseID + `">
  `;
}

function AddEntreprise(icon, name, mail, address, city, website, description, nbCollab, creationDate, avgAge, revenue, review) {
  const dest = document.getElementById("sectioncontainer");
  const template = document.createElement("section");
  template.setAttribute("id", "entreprise" + entrepriseID)
  template.innerHTML = templateEntreprise(icon, name, mail, address, city, website, description, nbCollab, creationDate, avgAge, revenue);
  dest.appendChild(template);
  let j = entrepriseID;

  setTimeout(function () {
    AddStars(review, j);
  }, 10);
  entrepriseID++;
}

function AddMoreEntreprise(nb) {
  for (let i = 0; i < nb; i++) {
    AddEntreprise("cesi", "Capgemini", "nevergonnagive@you.up", "8 rue nevergonnagive", "19651 Youupp", "Entreprise.fr", `Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut consectetur nulla nec hendrerit molestie. Sed luctus, lectus vitae tempor fermentum, augue purus rutrum massa, et dapibus lorem lacus non lorem. Sed aliquet dui elit, sed blandit lectus pharetra ut. Sed ut est imperdiet, cursus lectus cursus, posuere arcu. Praesent laoreet libero sapien, ut scelerisque nisl suscipit quis. Mauris sit amet luctus ex. Nunc nec urna id ante egestas luctus iaculis eleifend nulla. Praesent metus ante, fermentum non suscipit ut, pellentesque at odio. Ut iaculis, sem a facilisis convallis, sem ante interdum lorem, et rutrum tellus felis sit amet nunc. Suspendisse eu lorem ultrices, cursus nunc non, pharetra eros. Vivamus tristique rutrum ultricies. Mauris sed lobortis quam. Duis congue interdum urna, non finibus orci fringilla eu. Maecenas posuere ligula eget elit tempus faucibus. Praesent tempor eros id risus ornare, in efficitur magna sodales. Sed gravida metus dui, vel aliquet leo posuere non. Etiam aliquam, magna eu hendrerit consectetur, purus odio commodo nisl, non finibus justo erat vel felis. Nullam faucibus sodales diam sed scelerisque. Maecenas vitae libero sit amet urna feugiat maximus. Maecenas non ante ac orci dictum vulputate laoreet eu purus. Mauris tempus non erat at malesuada. Cras volutpat odio neque. Vivamus interdum aliquet mauris, nec convallis dui ultrices in. Donec in laoreet ante. Proin eget sem ac sapien condimentum ullamcorper. Nullam sed semper neque. Integer at consequat massa. Cras fermentum consectetur nisi, sit amet hendrerit elit fringilla id. Maecenas feugiat orci ut fringilla auctor. Proin luctus, arcu sed facilisis mollis, lectus tellus interdum mi, quis consequat dui nisl et magna. Mauris porta venenatis purus. Duis eu dui in nulla tempus malesuada a sit amet magna. Vivamus pharetra quam eget massa venenatis, id rutrum sapien consectetur. Donec ullamcorper libero eu hendrerit malesuada. Proin dictum dolor augue, at laoreet neque egestas quis. Fusce accumsan congue vehicula. Vivamus interdum velit a ultricies laoreet. Mauris gravida maximus tellus, quis pharetra dui viverra eu. Aenean id pharetra mi, non placerat ligula. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae; Vestibulum accumsan nulla ac gravida tristique. Vivamus vitae augue dui. Cras finibus mi eu eleifend sollicitudin. Nullam sollicitudin finibus ex rhoncus cursus. Aliquam viverra turpis felis, eget vulputate ligula condimentum eu. Morbi in urna in est venenatis tempor sit amet non risus. Etiam ex dolor, volutpat quis lacinia ut, aliquam eu ex. Etiam quis luctus urna, vitae convallis est. Donec blandit risus in est malesuada commodo. Maecenas vestibulum lectus urna, nec dictum urna pulvinar sed. Sed magna lorem, pulvinar consectetur maximus in, fringilla et lorem. Etiam sit amet viverra elit. Vivamus non orci sed eros tincidunt condimentum sit amet eu lacus. Duis nec arcu sit amet urna fermentum tristique fringilla quis sapien. Fusce euismod sapien sit amet augue fermentum, sed elementum nunc placerat. Integer in tincidunt sem, vel porta libero. Morbi eget ullamcorper ex.`, 13, 3054, 2, 54, Math.floor(Math.random() * 5));
  }
}

function CheckPerms() {
  switch (userPerms) {
    case 0: // Etudiant 
      for (let i = 0; i < 5; i++) {
        document.getElementById("edit" + i).className = "hidden";
      }
      document.getElementById("addbtn").className = "hidden";
      break;
    case 1: // Pilote
      for (let i = 0; i < 5; i++) {
        document.getElementById("edit" + i).className = "hidden";
      }
      document.getElementById("addbtn").className = "hidden";
      break;
    case 2: // Admin
      for (let i = 0; i < 5; i++) {
        document.getElementById("edit" + i).className = "icon";
      }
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
  AddMoreEntreprise(5);
  CheckPerms();
}
else if (window.location.pathname == "/Projet-dev-web/editEntreprise.html") {
  console.log("mode : " + localStorage.getItem("editEntrepriseMode") + " selected : " + localStorage.getItem("selectedEntrepriseID"))
  if(localStorage.getItem("editEntrepriseMode") == "edit")
    document.getElementById("edittitle").textContent = "Modifier une entreprise";
  else
    document.getElementById("edittitle").textContent = "Créer une entreprise";
}


