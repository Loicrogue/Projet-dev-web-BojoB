//let type_utilisateur = localStorage.getItem("type_utilisateur");

let apiUrl = 'https://bojob.fr/api/candidatures/read?ID_stage=';
//postuleJob(localStorage.getItem("idStage"));
let id = localStorage.getItem("idStage");
let mode = localStorage.getItem("mode");

//alert(mode)


modifOffre(mode, id);

document.getElementById("toggleButton").addEventListener("click", function (event) {
  event.preventDefault(); // Empêcher le rechargement de la page
  toggleMenu();
});

function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}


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

  if (localStorage.getItem("editOffreMode") == "edit") {
    form.addEventListener("submit", function (event) {
      event.preventDefault();

      const type_utilisateur = form.querySelector("select[name='type_utilisateur']").value;
      const nom = form.querySelector("input[name='nom']").value;
      const prenom = form.querySelector("input[name='prenom']").value;
      const age = form.querySelector("input[name='age']").value;
      const mail = form.querySelector("input[type='email']").value;
      const password = form.querySelector("input[type='password']").value;
      const description_ = form.querySelector("textarea[name='description_']").value;
      const cheminImg = "random";
      //const promo = form.querySelector("input[name='promo']").value;
      const ID_promo = form.querySelector("input[name='promotion']").value;
      const ID_utilisateur = OffreID;//IDSelect;
      // console.log("aaaaa :", type_utilisateur);
      //console.log(type_utilisateur, age, nom, description_);
      console.log(age);
      //alert(login, password);      
      sendData(ID_utilisateur, type_utilisateur, nom, prenom, age, password, mail, description_, cheminImg, ID_promo);
    });
  }
});





// ajout 



document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("form");

  if (localStorage.getItem("editOffreMode") == "add") {

    form.addEventListener("submit", function (event) {
      event.preventDefault();

      const type_utilisateur = form.querySelector("select[name='type_utilisateur']").value;
      const nom = form.querySelector("input[name='nom']").value;
      const prenom = form.querySelector("input[name='prenom']").value;
      const age = form.querySelector("input[name='age']").value;
      const mail = form.querySelector("input[type='email']").value;
      const password = form.querySelector("input[type='password']").value;
      const description_ = form.querySelector("textarea[name='description_']").value;
      const cheminImg = "testrandom.jpg";
      const login = "random ta capte";
      const ID_promo = form.querySelector("input[name='promotion']").value;

      let apiUrlCreate;

      if (type_utilisateur == 0) {
        apiUrlCreate = "https://bojob.fr/api/Offres/createEtudiant"
      }
      else if (type_utilisateur == 1) {
        apiUrlCreate = "https://bojob.fr/api/Offres/createPilote"
      }

      create(apiUrlCreate, login, type_utilisateur, nom, prenom, age, password, mail, description_, cheminImg, ID_promo);
    });
  }
});


