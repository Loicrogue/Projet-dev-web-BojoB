

let apiUrl = 'https://bojob.fr/api/offres/read';
let jobID = 0;
//let userPerms = 2;
let type_utilisateur = 0;
localStorage.setItem("type_utilisateur", type_utilisateur);


document.getElementById("toggleButton").addEventListener("click", function(event) {
  event.preventDefault(); // Empêcher le rechargement de la page
  toggleMenu();
});

function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

function templateJob(id, intitule, description, mail, adresse, ville, site, promo, debut, fin, entreprise, salaire, placeDispo, competence, elevePostule) {

    return `
  <div class="haut">
    <p class="intitule">`+ intitule +`</p>
  </div>

  <label for="description">Description du poste</label>
  <textarea rows="6" type="text" id="description" readonly>`+ description +`</textarea>

  <section>
    <p class="info2" id="mail">Mail : `+ mail +`</p>
    <p class="salaire info2" id="adresse">Adresse : `+ adresse +`</p>
    <p class="salaire info2" id="ville">Ville : `+ ville +`</p>
    <p class="salaire info2" id="site">Site : `+ site +`</p>

    <p class="salaire info2" id="promotion">Promotion(s) : `+ promo +`</p>

    <p class="salaire info2" id="date_debut">date de début : `+ debut +`</p>
    <p class="salaire info2" id="date_fin">date de fin : `+ fin +`</p>
    
    <p class="salaire info2" id="entreprise">Entreprise : `+ entreprise +`</p>
    <p class="salaire info2" id="salaire">Salaire : `+ salaire +`</p>
    
    <p class="salaire info2" id="compentence">Compétence(s) : `+ competence +`</p>
    <p class="salaire info2" id="place">Nombre de place proposé : `+ placeDispo +`</p>
    <p class="salaire info2" id="elevePostule">Nombre d'élèves ayant postulé : `+ elevePostule +`</p>
    <p class="salaire info2" id="placeRestante">Nombre de place disponible : `+ (placeDispo-elevePostule) +`</p>
  </section>

  <div class="btn">
  <button class="postuler" id="postule${id}" onclick="postuler(${id})">Postuler</button>
  </div>

  <div class="part3_rechercher">
        <img src="images/crayon.png" onclick="modifierOffre(${id})" name=modif class="crayon" alt="Crayon" width="25px" height="25px" id="edit${id}">
  </div>
    `;
  }


  function AddMoreJob(nb) {
    for (let i = 0; i < nb; i++) {
      AddJob();
    }
  }


  function AddJob() {
    fetch(apiUrl)
      .then((response) => {
        return response.json();
      })
      .then((data) => {
        
        const dest = document.getElementById("cadre");
        const template = document.createElement("div");
        template.className = "cont";
        //jobID = data[jobID].ID_stage
  
        try {  
          template.innerHTML = templateJob(jobID, data[jobID].nom_stage, data[jobID].description_, data[jobID].mail, data[jobID].adresse, data[jobID].nom_ville, data[jobID].Web,
            data[jobID].promo, data[jobID].date_debut, data[jobID].date_fin, data[jobID].nom_entreprise, data[jobID].salaire,
            data[jobID].place_etudiant, data[jobID].competence, data[jobID].candidature);
          //id, intitule, description, mail, adresse, ville, site, promo, debut, fin, entreprise, salaire, placeDispo, competence, elevePostule
          dest.appendChild(template);
          //Autorisation(type_user, jobID); // Appeler test avec l'ID du compte actuel
          jobID++; // Incrémenter CompteID après l'ajout du compte
  
        } catch (error) {
          return;
        }
      });
  }

 

  function postuler(id) {
    console.log(id);
    localStorage.setItem("idStage", id);
    window.location.href = "/offres/postuler";
  }

  function modifierOffre(id) {
    let mode = "edit";
    console.log(id);
    localStorage.setItem("idStage", id);
    localStorage.setItem("mode", mode);
    window.location.href = "/offres/edit";
  }

  function AjouterOffre() {
    let mode = "add";
    localStorage.setItem("mode", mode);
    window.location.href = "/offres/edit";
  }
  

/*
  function Autorisation(user, compteID) {
    if (user === "Admin" || user == "Pilote") {
  
      let boutonModif = document.getElementById("edit" + compteID); // Utiliser l'ID du compte actuel
      if (boutonModif) {
        boutonModif.style.display = 'none';
      }
    }
  }
*/



  function CheckPerms(CompteID) {  // pour plus tard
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

  AddMoreJob(3);