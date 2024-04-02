let apiUrl = '/Projet_/Projet-dev-web/api/comptes/read';
let jobID = 0;


function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }

function templateJob(mail, adresse, ville, site, promo, debut, fin, secteur, entreprise, salaire, placeDispo, competence, elevePostule) {
  
    return `
  <div class="haut">
    <p class="intitule">Programmeur python</p>
  </div>

  <label for="description">Description du poste</label>
  <textarea rows="6" type="text" id="description">fesfdsdvfsdfegwfdsgfdsgfdsgfdsgfdsgf gfdsg fdsg fds fdsqfdsgf gfsf dsqfdsq fdsq fdssq</textarea>

  <section>
    <p class="mail info" id="mail">Mail :</p>
    <p class="adresse info" id="adresse">Adresse : </p>
    <p class="adresse info" id="ville">Ville : </p>
    <p class="site info" id="site">Site : </p>

    <p class="promo info2" id="promotion">Promotion(s)</p>

    <p class="promo info2" id="date_debut">date de début : </p>
    <p class="promo info2" id="date_fin">date de fin : </p>

    <p class="secteur info2" id="secteur">Secteur(s) : </p>
    
    <p class="salaire info2" id="entreprise">Entreprise : </p>
    <p class="salaire info2" id="salaire">Salaire : </p>
    <p class="salaire info2" id="place">Nombre de place disponible : </p>
    <p class="salaire info2" id="compentence">Compétence(s) : </p>
    <p class="salaire info2" id="elevePostule">Nombre d'élèves ayant postulé : </p>
  </section>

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
