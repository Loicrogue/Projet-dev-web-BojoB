function toggleMenu() {
  let menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}


/*Changer de page*/
document.getElementById("Ajouter").addEventListener("click", function() {
  window.location.href = "creer_modif_suppr_etudiant.html";
});

document.getElementById("annuler").addEventListener("click", function() {
    window.location.href = "rechercher_etudiant.html";
});