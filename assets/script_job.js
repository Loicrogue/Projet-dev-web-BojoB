let apiUrl = '/Projet_/Projet-dev-web/api/comptes/read';
let jobID = 0;


function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }

function templateJob() {
  
    return `
  <div class="haut">
    <p class="intitule">Programmeur python</p>
    <p class="intitule">Chez Aymerick</p>
  </div>

  <label for="description">Description du poste</label>
  <textarea rows="6" type="text" id="description">fesfdsdvfsdfegwfdsgfdsgfdsgfdsgfdsgf gfdsg fdsg fds fdsqfdsgf gfsf dsqfdsq fdsq fdssq</textarea>

  <p class="mail info">mail@gmail</p>
  <p class="adresse info">15 rue jean claude</p>
  <p class="site info">cesi.fr</p>

  <p class="promo info2">A2</p>
  <p class="secteur info2">Dévellopement web</p>
  <p class="lieu info2">Marseille</p>
  <p class="salaire info2">Salaire</p>

  <div class="btn">
    <button class="postuler">Postuler</button>
  </div>
    `;
  }


  function AddMoreJob(nb) {
    for (let i = 0; i < nb; i++) {
      AddJob();
    }
  }

  function AddJob() {
    const dest = document.getElementById("cadre");
    const template = document.createElement("div");
    template.className = "cont";
    template.innerHTML = templateJob();
    dest.appendChild(template);
    jobID++; // Incrémenter jobID après l'ajout du job
    console.log(jobID);
  }
