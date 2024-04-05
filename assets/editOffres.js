//let type_utilisateur = localStorage.getItem("type_utilisateur");

let apiUrl = 'https://bojob.fr/api/candidatures/read?ID_stage=';
//postuleJob(localStorage.getItem("idStage"));
let id = localStorage.getItem("idStage");
let mode = localStorage.getItem("mode");

//alert(mode)


modifOffre(mode, id);


//////////////////////////////////////////

function annuler() {
  window.location.href = "/offres";
};


///////////////////////////////////////////


function modifOffre(mode, id) { // modes : edit | add
  if (mode == "add") {
    console.log("Entering creator mod");
  }
  else if (mode == "edit") {
    console.log("Entering editor mod " + id);
    FillInputsOffre(id);
  }
  else {
    console.log("Error : No mode selected");

  }
}


///////////////////////////////////////////


function FillInputsOffre(id) {
  apiUrl = apiUrl + id;
  console.log('https://bojob.fr/api/offres/read?ID_stage='+id)
  fetch('https://bojob.fr/api/offres/read?ID_stage='+id)
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      jobID = data[id].ID_stage;
      //alert(jobID);
      
      document.getElementById("nomOffre").value = data[id].nom_stage;
      document.getElementById("nomEntreprise").value = data[id].nom_entreprise;
      document.getElementById("description").innerText = data[id].description_;
      document.getElementById("salaire").value = data[id].salaire;

      switch(data[id].promo) {
        case 'A1 informatique':
          document.getElementById("A1I").checked = data[id].promo;
          break;
        case 'A2 informatique':
          document.getElementById("A2I").checked = data[id].promo;
          break;
        case 'A1 BTP':
          document.getElementById("A1B").checked = data[id].promo;
          break;
        case 'A2 BTP':
          document.getElementById("A2B").checked = data[id].promo;
          break;
        case 'A3 BTP':
          document.getElementById("A3B").checked = data[id].promo;
          break;
      }
    });
}


document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("form");

  if (mode == "edit") {
    form.addEventListener("submit", async function (event) {
      event.preventDefault();

      const nomOffre = form.querySelector("#nomOffre").value;
      //const nomEntreprise = form.querySelector("#nomEntreprise").value;
      const description = form.querySelector("#description").value;
      const salaire = form.querySelector("#salaire").value;

      let promo;
      if (form.querySelector("#A1I").checked) {
        promo = "A1 informatique";
      } else if (form.querySelector("#A2I").checked) {
        promo = "A2 informatique";
      } else if (form.querySelector("#A1B").checked) {
        promo = "A1 BTP";
      } else if (form.querySelector("#A2B").checked) {
        promo = "A2 BTP";
      } else if (form.querySelector("#A3B").checked) {
        promo = "A3 BTP";
      }

      try {
        const IdPromo = await selectIdPromo(promo);
        sendModif(jobID, nomOffre, description, salaire, IdPromo);
        
      } catch (error) {
        console.error('Erreur lors de la récupération de l\'ID de l\'entreprise:', error);
      }
    });
  }
});


function sendModif(id_stage, nomOffre, description, salaire, idPromo) {

  try {

    fetch('https://bojob.fr/api/offres/update', {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({

        ID_stage: id_stage,
        nom_stage: nomOffre,
        ID_promo: idPromo,
        salaire: salaire,
        description_: description,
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
        //window.location.href = "/offres";
      })

  } catch (e) {
    console.error(e);
  }
}


async function selectIdPromo(promo) {
  try {
    const response = await fetch(`https://bojob.fr/api/promos/read?promo=${encodeURIComponent(promo)}`);
    if (!response.ok) {
      throw new Error(`Erreur: ${response.status}`);
    }
    const data = await response.json();
    if (data.length > 0) {
      const idPromo = data[0].ID_promo;
      console.log("ID de la promo:", idPromo);
      return idPromo;
    } else {
      throw new Error("Aucune entreprise trouvée avec ce nom.");
    }
  } catch (error) {
    throw new Error('Erreur lors de la requête:', error);
  }
}




// ajout 



document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("form");

  if (mode == "add") {

    form.addEventListener("submit", async function (event) {
      event.preventDefault();

      const nomOffre = form.querySelector("#nomOffre").value;
      const idEntreprise = form.querySelector("#nomEntreprise").value;
      const description = form.querySelector("#description").value;
      const salaire = form.querySelector("#salaire").value;

      let promo;
      if (form.querySelector("#A1I").checked) {
        promo = "A1 informatique";
      } else if (form.querySelector("#A2I").checked) {
        promo = "A2 informatique";
      } else if (form.querySelector("#A1B").checked) {
        promo = "A1 BTP";
      } else if (form.querySelector("#A2B").checked) {
        promo = "A2 BTP";
      } else if (form.querySelector("#A3B").checked) {
        promo = "A3 BTP";
      }

      try {
        const idPromo = await selectIdPromo(promo);
        createOffre(nomOffre, idEntreprise, description, salaire, idPromo);
        
      } catch (error) {
        console.error('Erreur lors de la récupération de l\'ID de l\'entreprise:', error);
      }
    });
  }
});

function createOffre(nomOffre, idEntreprise, description, salaire, idPromo) {

  try {

    fetch('https://bojob.fr/api/offres/create', {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({
        ID_entreprise: idEntreprise,
        nom_stage: nomOffre,
        ID_promo: idPromo,
        salaire: salaire,
        description_: description,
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
        //window.location.href = "/offres";
      })

  } catch (e) {
    console.error(e);
  }
}

let retour = document.getElementById("cancel");
retour.addEventListener('click', function () {
  window.location.href = "/offres";
})