let entrepriseID = 0;
let userPerms = 2; // 0 = Etudiant, 1 = Pilote, 2 = Admin

let secteurs = ["Tous"];
let localite = ["Toutes"];
let note = ["Pas de filtre", "Croissant", "Décroissant"];
let nbpostul = ["Pas de filtre", "Croissant", "Décroissant"]

let IDSelect;

let apiUrl = '/Projet_/Projet-dev-web/api/entreprises/read';


function AddStars(note, id) {
    const dest = document.getElementById("stars" + (id));
    const template = document.createElement("div");
    if (note == 0) {
        template.innerHTML = '<img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star">';
    }
    else if (note == 1) {
        template.innerHTML = '<img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star">';
    }
    else if (note == 2) {
        template.innerHTML = '<img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star">';
    }
    else if (note == 3) {
        template.innerHTML = '<img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star">';
    }
    else if (note == 4) {
        template.innerHTML = '<img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/empty_star.png" class="star">';
    }
    else if (note == 5) {
        template.innerHTML = '<img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star"><img draggable="false" src="images/star.png" class="star">';
    }

    dest.appendChild(template);
}

function templateEntreprise(icon, banner, name, mail, address, city, website, description, nbCollab, creationDate, nbCandidats, revenue, id) {
    return `
  <div class="alignelements">
    <img src="images/`+ icon + `.png" draggable="false" class="borderedicon">
    <h3 class="sectiontitle">`+ name + `</h3>
  </div>
  <img src="images/`+ banner + `.png" draggable="false" class="pc borderedimg">
  <div class="stars" id="stars`+ id + `">
  </div>
  <div class="imgTxt">
    <img src="images/mail.png" draggable="false" class="star">
    <p class="mediumtext">`+ mail + `</p>
  </div>
  <div class="imgTxt">
    <img src="images/building.png" draggable="false" class="star">
    <div class="adress">
      <p class="mediumtext">`+ address + `\n</p>
      <p class="mediumtext">`+ city + `</p>
    </div>
  </div>
  <div class="imgTxt">
    <img src="images/internet.png" draggable="false" class="star">
    <p class="mediumtext">` + website + `</p>
  </div>
  <div class="description">
    <h3 class="descriptiontitle">Description</h3>
    <p>` + description + `</p>
  </div>
  <div class="stats">
    <div class="stat">
      <h3>Collaborateurs</h3>
      <p>` + nbCollab + `</p>
    </div>
    <div class="stat">
      <h3>Année de création</h3>
      <p>` + creationDate + `</p>
    </div>
    <div class="stat">
      <h3>Nb Candidats</h3>
      <p>` + nbCandidats + `</p>
    </div>
    <div class="stat">
      <h3>Chiffre d'affaires</h3>
      <p>` + revenue + `€</p>
    </div>
  </div>
  <img src="images/pencil.png" draggable="false" class="icon" id="edit`+ id + `">
  `;
}

function AddEntreprise() {

    fetch(apiUrl)
        .then((response) => {
            return response.json();
        })
        .then((data) => {
            const dest = document.getElementById("sectioncontainer");
            const template = document.createElement("section");
            template.setAttribute("id", "entreprise" + entrepriseID)

            try {
                template.innerHTML = templateEntreprise(data[entrepriseID].chemin_logo, data[entrepriseID].chemin_banniere, data[entrepriseID].nom_entreprise, data[entrepriseID].mail, data[entrepriseID].adresse, data[entrepriseID].nom_ville, data[entrepriseID].Web, data[entrepriseID].description_, data[entrepriseID].nb_collab, data[entrepriseID].date_creation, data[entrepriseID].nb_candidature, data[entrepriseID].CA, entrepriseID);
            } catch (error) {
                return;
            }
            dest.appendChild(template);
            let j = entrepriseID
            setTimeout(function () {
                AddStars(Math.floor(data[j].moyenne_note), j);

            }, 10);
            CheckPerms(entrepriseID);
            entrepriseID++;
        });
}

function AddMoreEntreprise(nb) {
    for (let i = 0; i < nb; i++) {
        AddEntreprise();
    }
}

function AddFilter(name, table) {
    if (name != "note" && name != "nbpostul") {
        const url = "/Projet_/Projet-dev-web/api/" + name;

        fetch(url)
            .then((response) => {
                return response.json();
            })
            .then((data) => {
                for (let i = 0; i < data.length; i++) {
                    if (name == "secteur") {
                        table.push(data[i].activite);
                    }
                    else if (name == "ville") {
                        table.push(data[i].nom_ville);
                    }
                }

                let s = ""
                for (let i = 0; i < table.length; i++) {
                    s += `<option value="` + table[i] + `">` + table[i] + `</option>`;
                }
                document.getElementById(name).innerHTML = s;
            });
    }
    else {
        let s = ""
        for (let i = 0; i < table.length; i++) {
            s += `<option value="` + table[i] + `">` + table[i] + `</option>`;
        }
        document.getElementById(name).innerHTML = s;
    }

}

function CheckPerms(entrepriseID) {
    switch (userPerms) {
        case 0: // Etudiant 
            document.getElementById("edit" + entrepriseID).className = "hidden";
            document.getElementById("addbtn").className = "hidden";
            break;
        case 1: // Pilote
            document.getElementById("edit" + entrepriseID).className = "hidden";
            document.getElementById("addbtn").className = "hidden";
            break;
        case 2: // Admin
            document.getElementById("edit" + entrepriseID).className = "icon";
            document.getElementById("addbtn").className = "addbtn";
            break;
    }
}

window.onclick = e => {
    const regexEdit = /edit\d/;
    if (regexEdit.test(e.target.id)) {
        ModifEntreprise("edit", e.target.id.replace(/^\D+/g, ''));
    }


    // console.log(e.target);  // to get the element
    // console.log(e.target.id);  // to get the element tag name alone
}

function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

function ModifEntreprise(mode, id) {
    if (mode == "add") {
        window.location.href = "editEntreprise.php";
        localStorage.setItem("editEntrepriseMode", mode);
        console.log("Entering company creator")
    }
    else if (mode == "edit") {
        window.location.href = "editEntreprise.php";
        localStorage.setItem("editEntrepriseMode", mode);
        localStorage.setItem("selectedEntrepriseID", id);
        console.log("Entering editor of company " + id)
    }
    else {
        console.log("Error : No mode selected");
    }
}

function FillInputsEntreprise(id) {

    fetch(apiUrl)
        .then((response) => {
            return response.json();
        })
        .then((data) => {
            IDSelect = data[id].ID_entreprise;
            document.getElementById("name").value = data[id].nom_entreprise;
            document.getElementById("email").value = data[id].mail;
            document.getElementById("address").value = data[id].adresse;
            document.getElementById("website").value = data[id].Web;
            // document.getElementById("logo").file   = data[id].chemin_logo;
            // document.getElementById("banner").value = data[id].chemin_banniere;
            document.getElementById("collab").value = data[id].nb_collab;
            document.getElementById("creationdate").value = data[id].date_creation;
            // document.getElementById("avgage").value = data[id].nb_candidature;
            document.getElementById("revenue").value = data[id].CA;
            document.getElementById("description2").value = data[id].description_;
        });
}

// Chercher entreprise
if (window.location.pathname == "/Projet_/Projet-dev-web/entreprise.php") {
    AddFilter("secteur", secteurs);
    AddFilter("ville", localite);
    AddFilter("note", note);
    AddMoreEntreprise(5);

    document.getElementById("form").addEventListener('change', function () {
        // Reset la page
        document.getElementById("sectioncontainer").innerHTML = "";
        entrepriseID = 0;

        apiUrl = '/Projet_/Projet-dev-web/api/entreprises/read?'

        secteurFilter = document.getElementById("secteur").value;
        villeFilter = document.getElementById("ville").value;
        noteFilter = document.getElementById("note").value;
        searchFilter = document.getElementById("searchInput").value;
        

        if (noteFilter != "Pas de filtre") {
            if (noteFilter == "Décroissant") {
                console.log("efe");
                apiUrl = "/Projet_/Projet-dev-web/api/entreprises/byNote?";
            }
            else if (noteFilter == "Croissant")
                apiUrl = "/Projet_/Projet-dev-web/api/entreprises/byNoteDesc?";
        }
        if (secteurFilter != "Tous") {
            apiUrl += ("secteur=" + secteurFilter + "&");
        }
        if (villeFilter != "Toutes") {
            apiUrl += ("ville=" + villeFilter + "&");
        }
        if (searchFilter != "") {
            apiUrl += ("nom=" + searchFilter + "&");
        }
        if (villeFilter == "Toutes" && secteurFilter == "Tous" && noteFilter == "Pas de filtre" && searchFilter == "") {
            apiUrl = '/Projet_/Projet-dev-web/api/entreprises/read';
        }



        AddMoreEntreprise(5);

    });

}
// Modifier / Créer entreprise
else if (window.location.pathname == "/Projet_/Projet-dev-web/editEntreprise.php") {
    console.log("mode : " + localStorage.getItem("editEntrepriseMode") + " selected : " + localStorage.getItem("selectedEntrepriseID"))

    if (localStorage.getItem("editEntrepriseMode") == "edit") {
        document.getElementById("edittitle").textContent = "Modifier une entreprise";
        FillInputsEntreprise(localStorage.getItem("selectedEntrepriseID"));
    }
    else
        document.getElementById("edittitle").textContent = "Créer une entreprise";

    const form = document.querySelector("#form_modif");




    // moi

    document.addEventListener("DOMContentLoaded", function () {
        const form = document.querySelector("form");
        

        if (localStorage.getItem("editEntrepriseMode") == "edit") {
            alert("tg je modif");
            form.addEventListener("submit", function (event) {
                event.preventDefault(); // Empêche l'envoi du formulaire par défaut

                //const ID = localStorage.getItem("selectedEntrepriseID");

                const nom = form.querySelector("input[name='Nom']").value;
                const mail = form.querySelector("input[type='email']").value;
                const adresse = form.querySelector("input[name='adresse']").value;
                const site = form.querySelector("input[name='site']").value;
                //const logo = form.querySelector("input[name='logo']").value;
                //const banniere = form.querySelector("input[name='banniere']").value;
                const collaborateurs = form.querySelector("input[name='collaborateur']").value;
                const creation = form.querySelector("input[name='creation']").value;
                const CA = form.querySelector("input[name='CA']").value;
                const description = form.querySelector("textarea[name='description']").value;

                const ID_entreprise = IDSelect;
                // Vous pouvez maintenant utiliser les valeurs d'email et de mot de passe pour effectuer des actions, comme l'envoi à un serveur via une requête AJAX, par exemple
                //console.log(nom, email, CA, description);

                //alert(login, password);
                sendData(ID_entreprise, nom, mail, adresse, site, collaborateurs, creation, CA, description);
            });
        }

    });

    // moi

    function sendData(ID_entreprise, nom, mail, adresse, site, collaborateurs, creation, CA, description) {

        try {
            //console.log("post");
            fetch("/Projet_/Projet-dev-web/api/entreprises/update", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    ID_entreprise: ID_entreprise,
                    nom: nom,
                    mail: mail,
                    adresse: adresse,
                    site: site,
                    collaborateurs: collaborateurs,
                    creation: creation,
                    CA: CA,
                    description: description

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
                    console.log(text); // Affiche le texte reçu de la réponse
                    window.location.replace("/Projet_/Projet-dev-web/Entreprise.php");
                    /*
                                        if (text === "true") {
                                            window.location.replace("http://localhost/Projet_/Projet-dev-web/Entreprise.php");
                                        }
                                        else {
                                            console.log("La réponse n'est pas true.");
                                        }*/
                })


            //window.location.href = "entreprise.html";
        } catch (e) {
            console.error(e);
        }
    }

    // Take over form submission
    /*
    form.addEventListener("submit", (event) => {
        event.preventDefault();
        sendData();
    });*/

    // Take over form submission
    document.getElementById("annuler").addEventListener("click", (event) => {
        console.log("annuler");
        window.location.href = "entreprise.php";
    });

    // Take over form submission
    document.getElementById("supprimer").addEventListener("click", (event) => {

        if (window.confirm("Voulez-vous vraiment supprimer cette entreprise ?")) {
            console.log("c moiii : ", IDSelect);
            deleteEntreprise(IDSelect);
            window.location.href = "entreprise.php";

            
        }
    });
}