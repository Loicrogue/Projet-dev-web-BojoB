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
statSecteur();

function statSecteur() {
    console.log("AAAAAAAAAAAAA")
    try {
        //console.log("post");
        fetch("/Projet_/Projet-dev-web/api/entreprises/statSecteur", {
            method: "GET",
            headers: {
                "Content-Type": "application/json"
            },
        })
            .then(response => {
                console.log(response.activite);
                
                if (!response.ok) {
                    throw new Error(`Erreur: ${response.status}`);
                }
                return response.text(); // Retourne la promesse du texte de la réponse
            })
            .then(text => {
                //console.log(text); // Affiche le texte reçu de la réponse
               
            });
    } catch (error) {
        console.error('Erreur:', error);
    }
}




