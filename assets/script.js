let type_utilisateur = localStorage.getItem("type_utilisateur");
let jobID = 1;
let apiUrl = 'localhost/Projet_/Projet-dev-web/api/candidatures/read?ID_stage=';
postuleJob(localStorage.getItem("idStage"));

function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

function annuler() {
  window.location.href = "/Projet_/Projet-dev-web/findJob.php";
};

function postuleJob(id) {
  apiUrl = apiUrl + id;
  console.log('localhost/Projet_/Projet-dev-web/api/candidatures/read?ID_stage='+id)
  fetch('/Projet_/Projet-dev-web/api/candidatures/read')
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      try {
        jobID = data[id].ID_stage;
        console.log(id);
        console.log(jobID);
        document.getElementById("nomstage").textContent = data[id].nom_stage;
        document.getElementById("nomentreprise").textContent = data[id].nom_entreprise;
        document.getElementById("description").textContent = data[id].description_;
      } catch (error) {
        return;
      }
    });
}


//const form = document.querySelector("form");
    // moi
  
    document.addEventListener("DOMContentLoaded", function () {
      const form = document.querySelector("#form");
      //
  
      form.addEventListener("submit", function (event) {
        event.preventDefault();
        const description = form.querySelector("textarea").value;
        const CV = "CV_test.pdf";

    
        sendPostule(description, CV);
      });
    });



function sendPostule(lettreMotivation, CV) {
  try {
    //console.log("post");
    fetch("/Projet_/Projet-dev-web/api/candidatures/postuler", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({

        ID_utilisateur: 1,
        ID_stage: 8,
        CV: CV,
        lettreMotivation: lettreMotivation,
        date: "2020-02-02"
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