function toggleMenu() {
  let menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

/*Changer de page*/
function Modifier() {
  window.location.href = "creer_modif_suppr_etudiant.html";
};

function Annuler() {
  window.location.href = "rechercher_etudiant.html";
};

function Ajouter() {
  
};