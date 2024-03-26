function deleteEntreprise(ID_entreprise) {
    console.log("AAAAAAAAAAAAA", ID_entreprise)
    try {
        //console.log("post");
        fetch("http://localhost/Projet_/Projet-dev-web/api/entreprises/delete", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                ID_entreprise: ID_entreprise
            }),
        })
            .then(response => {
                //console.log(response);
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

