
/*
(() => {
    "use strict";
    // Sélection de l'élément de formulaire avec l'ID 'form-login' et gestionnaire d'événement sur la soumission
    $('#form-login').on("submit", function() {

        // Envoi d'une requête AJAX
        $.ajax({

            // URL de l'API
            url: "https://bojob.ani-bankai.fun/API_projet/API",

            // Données à envoyer (sérialisation du formulaire actuel)
            data: $(this).serialize(),

            // Méthode HTTP (POST dans ce cas)
            method: "post",

            // Fonction à exécuter en cas de succès de la requête
            success: function(data) {
                // Manipulation des données de réponse
                // Note : Il semble manquer du code à l'intérieur de cette fonction pour traiter les données reçues.
            }
        })
    })
})*/


document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector("form");

    form.addEventListener("submit", function(event) {
        event.preventDefault(); // Empêche l'envoi du formulaire par défaut

        const login = form.querySelector("input[type='login']").value;
        const password = form.querySelector("input[type='password']").value;

        // Vous pouvez maintenant utiliser les valeurs d'email et de mot de passe pour effectuer des actions, comme l'envoi à un serveur via une requête AJAX, par exemple
        console.debug("login:", login);
        console.debug("password:", password);
        //alert(login, password);
        connexion(login, password);
    });
});



function connexion(login, password) {
    try {
        console.log("je suis juste avant le post api");
        fetch("/api/connexion", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body : JSON.stringify({
                login: login, 
                password: password
            })
        })
            .then(response => {
                //console.log(response);
                //console.log("test1");
                if (!response.ok) {
                    throw new Error(`Erreur: ${response.status}`);
                }
                //console.log(response.ok)
                return response.text(); // Retourne la promesse du texte de la réponse
            })
            .then(text => {
                //console.log("test2");
                console.log(text); // Affiche le texte reçu de la réponse
                
                if (text === "true") {
                    //console.log("mais je crois que ca marche !!");
                    //console.log("je change de page");
                    //localStorage.setItem('ID_user', document.getElementById(iduser).value);
                    window.location.replace("/accueil");
                }
                else {
                    console.log("La réponse n'est pas true.");
                }
            })

            .catch(error => {
                console.log("Erreur:", error);
                //alert(data);
                //window.location.replace("http://localhost/Projet/compte.html");
            });

    console.log("termine");
    } catch (error) {
        console.log("Test d'erreur:", error);
        
    }
}
