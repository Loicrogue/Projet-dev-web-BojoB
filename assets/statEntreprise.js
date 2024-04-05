let pieCanvas = [
    document.getElementById('secteur'),
    document.getElementById('ville')
];

let dataStat = [
    [],
    []
];

let nom = [
    [],
    []
];

let title = [
    'Secteurs d\'activités des entreprises',
    'Présence des entreprises par ville'
];

let label = [
    '',
    ''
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


                // let somme = 0;
                // data.forEach(element => {
                //     somme = somme + parseInt(element["COUNT(secteur.activite)"]);
                // });

                // data.forEach(item => {
                //     pourcentage(item.activite, item["COUNT(secteur.activite)"], somme);
                // });

                data.forEach(element => {
                    nom[0].push(element.activite);
                    dataStat[0].push(element['COUNT(secteur.activite)']);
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

                data.forEach(element => {
                    nom[1].push(element.nom_ville);
                    dataStat[1].push(element['COUNT(ville.nom_ville)']);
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