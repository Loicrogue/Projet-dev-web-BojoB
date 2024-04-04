document.getElementById("toggleButton").addEventListener("click", function(event) {
    event.preventDefault(); // Empêcher le rechargement de la page
    toggleMenu();
  });
  
  function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }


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


// graphe

const destSecteur = document.getElementById("graph");
const destVille = document.getElementById("graph1");
const destCandidature = document.getElementById("graph2");
//const template = document.createElement("div");
statSecteur();
statVille();
statCandidature();


function statSecteur() {

    try {
        fetch("/Projet_/Projet-dev-web/api/entreprises/statSecteur", {
            method: "GET",
            headers: {
                "Content-Type": "application/json"
            },
        })
            .then(response => {

                return response.json();
            })
            .then(data => {

                let somme = 0;
                data.forEach(element => {
                    somme = somme + parseInt(element["COUNT(secteur.activite)"]);
                });
                    
                data.forEach(item => {
                    pourcentage(item.activite, item["COUNT(secteur.activite)"], somme);
                    console.log(item["COUNT(secteur.activite)"]);
                });
            })
            .catch(error => {
                console.error('Erreur de requête fetch:', error);
            });
    } catch (error) {
        console.error('Erreur:', error);
    }
}



function statVille() {

    try {
        fetch("/Projet_/Projet-dev-web/api/entreprises/statVille", {
            method: "GET",
            headers: {
                "Content-Type": "application/json"
            },
        })
            .then(response => {

                return response.json();
            })
            .then(data => {

                let somme = 0;
                data.forEach(element => {
                    somme = somme + parseInt(element["COUNT(ville.nom_ville)"]);
                });

                data.forEach(item => {
                    pourcentage2(item.nom_ville, item["COUNT(ville.nom_ville)"], somme);
                });
            })
            .catch(error => {
                console.error('Erreur de requête fetch:', error);
            });
    } catch (error) {
        console.error('Erreur:', error);
    }
}


function statCandidature() {

    try {
        fetch("/Projet_/Projet-dev-web/api/entreprises/statCandidature", {
            method: "GET",
            headers: {
                "Content-Type": "application/json"
            },
        })
            .then(response => {

                return response.json();
            })
            .then(data => {

                let somme = 0;
                data.forEach(element => {
                    somme = somme + parseInt(element["nombre_candidature"]);
                });

                data.forEach(item => {
                    pourcentage3(item.nom_entreprise, item["nombre_candidature"], somme);
                });
            })
            .catch(error => {
                console.error('Erreur de requête fetch:', error);
            });
    } catch (error) {
        console.error('Erreur:', error);
    }
}


function pourcentage(activite, nombre, total) {

    let pourcentage = (nombre / total) * 100;
    pourcentage = Math.round(pourcentage * 100) / 100;

    const template = document.createElement("div");
    template.classList.add("item");

    let color = randomColor();

    template.style.setProperty("--clr", color);
    template.style.setProperty("--val", pourcentage);
    template.innerHTML = templateSecteur(activite, pourcentage);
    destSecteur.appendChild(template);
}

function pourcentage2(ville, nombre, total) {

    let pourcentage = (nombre / total) * 100;
    pourcentage = Math.round(pourcentage * 100) / 100;

    const template = document.createElement("div");
    template.classList.add("item");

    let color = randomColor();

    template.style.setProperty("--clr", color);
    template.style.setProperty("--val", pourcentage);
    template.innerHTML = templateVille(ville, pourcentage);
    destVille.appendChild(template);
}


function pourcentage3(candidature, nombre, total) {

    let pourcentage = (nombre / total) * 100;
    pourcentage = Math.round(pourcentage * 100) / 100;

    const template = document.createElement("div");
    template.classList.add("item");

    let color = randomColor();

    template.style.setProperty("--clr", color);
    template.style.setProperty("--val", pourcentage);
    template.innerHTML = templateCandidature(candidature, pourcentage);
    destCandidature.appendChild(template);
}



function templateSecteur(activite, pourcentage) {
    console.log("AAA", activite, pourcentage);
    if (activite == "null" || pourcentage == 0) {
        return;
    }
    return `
    <div class="item" style="--clr: #069CDB; --val: ${pourcentage}">
        <div class="label">${activite}</div>
        <div class="value">${pourcentage}%</div>
    </div>`;
    
}


function templateVille(ville, pourcentage) {
    console.log("BBB", ville, pourcentage);
    if (ville == "null" || pourcentage == 0) {
        return;
    }
    return `
    <div class="item" style="--clr: #069CDB; --val: ${pourcentage}">
        <div class="label">${ville}</div>
        <div class="value">${pourcentage}%</div>
    </div>`;
}


function templateCandidature(candidature, pourcentage) {
    console.log("CCC", candidature, pourcentage);
    if (candidature == "null" || pourcentage == 0) {
        return;
    }
    return `
    <div class="item" style="--clr: #069CDB; --val: ${pourcentage}">
        <div class="label">${candidature}</div>
        <div class="value">${pourcentage}%</div>
    </div>`;
}


function randomColor() {
    const r = Math.floor(Math.random() * 100) + 120; // Valeur de rouge plus élevée pour des couleurs plus claires
    const g = Math.floor(Math.random() * 100) + 120; // Valeur de vert plus élevée pour des couleurs plus claires
    const b = Math.floor(Math.random() * 100) + 120; // Valeur de bleu plus élevée pour des couleurs plus claires

    const randomColor = "#" + r.toString(16).padStart(2, '0') + g.toString(16).padStart(2, '0') + b.toString(16).padStart(2, '0');

    return randomColor;
}





