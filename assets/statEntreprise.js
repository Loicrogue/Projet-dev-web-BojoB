let pieCanvas = [
    document.getElementById('secteur'),
    document.getElementById('ville'),
    document.getElementById('candidature')
];

let dataStat = [
    [],
    [],
    []
];

let nom = [
    [],
    [],
    []
];

let title = [
    'Secteurs dactivités des entreprises',
    'Présence des entreprises par ville',
    'Entreprises ayant les annonces les plus sollicités'
];

let label = [
    '',
    '',
    '',
];

let color = [
    '#EA4D4D',
    '#EBA25D',
    '#EBD35D',
    '#CBEB5D',
    '#95EB5D',
    '#5DEBB5',
    '#5DE0EB',
    '#5DA2EB',
    '#5F5DEB',
    '#995DEB',
    '#CB5DEB',
    '#EB5DB5'
];

function statSecteur() {
    try {
        fetch("https://bojob.fr/api/entreprises/statSecteur", {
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
                });

                graph(0);
            })

            .catch(error => {
                console.error('Erreur de requête fetch:', error);
            });
    } catch (error) {
        console.error('Erreur:', error);
    }
};


function statVille() {
    try {
        fetch("https://bojob.fr/api/entreprises/statVille", {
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
                graph(1);
            })

            .catch(error => {
                console.error('Erreur de requête fetch:', error);
            });
    } catch (error) {
        console.error('Erreur:', error);
    }
};


function statCandidature() {
    try {
        fetch("https://bojob.fr/api/entreprises/statCandidature", {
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


                data.forEach(element => {
                    nom[2].push(element["promo"]);
                    dataStat[2].push(element["count(prend.ID_stage)"]);
                });
                graph(2);
            })

            .catch(error => {
                console.error('Erreur de requête fetch:', error);
            });
    } catch (error) {
        console.error('Erreur:', error);
    }
};

function graph(i) {
    new Chart(pieCanvas[i], {
        type: 'pie',
        data: {
            labels: nom[i],
            datasets: [{
                label: label[i],
                data: dataStat[i],
                backgroundColor: color,
                hoverOffset: 40
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: title[i],
                    font: {
                        size: 28
                    }
                },
                legend: {
                    labels: {
                        font: {
                            size: 18
                        }
                    }
                }
            }
        }
    });
}

statSecteur()
statVille()
statCandidature()    