//alert("test");

document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    

    if (localStorage.getItem("editEntrepriseMode") == "add") {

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


function sendData(ID_entreprise, nom, mail, adresse, site, collaborateurs, creation, CA, description) {

    try {
        //console.log("post");
        fetch("http://localhost/Projet_/Projet-dev-web/api/entreprises/create", {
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
                //window.location.replace("http://localhost/Projet_/Projet-dev-web/Entreprise.php");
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


document.getElementById("annuler").addEventListener("click", (event) => {
    console.log("annuler");
    window.location.href = "entreprise.php";
});