let apiUrl = '/Projet_/Projet-dev-web/api//read';
let jobID = 0;


function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }

function templateJob(id, intitule, description, mail, adresse, ville, site, promo, debut, fin, secteur, entreprise, salaire, placeDispo, competence, elevePostule) {
  
    return `
  <div class="haut">
    <p class="intitule">`+intitule +`</p>
  </div>

  <label for="description">Description du poste</label>
  <textarea rows="6" type="text" id="description">`+ description +`</textarea>

  <section>
    <p class="mail info" id="mail">Mail : `+ mail +`</p>
    <p class="adresse info" id="adresse">Adresse : `+ adresse +`</p>
    <p class="adresse info" id="ville">Ville : `+ ville +`</p>
    <p class="site info" id="site">Site : `+ site +`</p>

    <p class="promo info2" id="promotion">Promotion(s) : `+ promo +`</p>

    <p class="promo info2" id="date_debut">date de début : `+ debut +`</p>
    <p class="promo info2" id="date_fin">date de fin : `+ fin +`</p>

    <p class="secteur info2" id="secteur">Secteur(s) : `+ secteur +`</p>
    
    <p class="salaire info2" id="entreprise">Entreprise : `+ entreprise +`</p>
    <p class="salaire info2" id="salaire">Salaire : `+ salaire +`</p>
    <p class="salaire info2" id="place">Nombre de place disponible : `+ placeDispo +`</p>
    <p class="salaire info2" id="compentence">Compétence(s) : `+ competence +`</p>
    <p class="salaire info2" id="elevePostule">Nombre d'élèves ayant postulé : `+ elevePostule +`</p>
  </section>

  <div class="btn">
    <button class="postuler" id="postule`+id+`">Postuler</button>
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

  AddMoreJob(3);


