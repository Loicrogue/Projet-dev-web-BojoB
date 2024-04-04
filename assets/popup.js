let testProfile = document.getElementById("tet");
let random = document.getElementById("popup");
//testProfile.style.display = "block";
testProfile.addEventListener("click", profile);

let depopProfile = document.getElementById("popup__close");
depopProfile.addEventListener("click", profileDepop);

function profile() {
  random.style.display = "block";
}

function profileDepop() {
  random.style.display = "none";
}

document.getElementById("toggleButton").addEventListener("click", function(event) {
  event.preventDefault(); // Empêcher le rechargement de la page
  toggleMenu();
});

function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}