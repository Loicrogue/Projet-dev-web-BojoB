let pieCanvas = [
  document.getElementById('competence'),
  document.getElementById('locality'),
  document.getElementById('promotion'),
  document.getElementById('duration')
];

let dataStat = [
  [],
  [],
  [],
  []
];

let nom = [
  [],
  [],
  [],
  []
];

let title = [
  'Statistique des comptétences',
  'Statistique des villes',
  'Statistique des promotions',
  'Statistique des durées'
];

let label = [
  '',
  'Nombre de poste',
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

function statCompetence() {
  try {
      fetch("https://bojob.fr/api/offres/statCompetence", {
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
              nom[0].push(element["competence"]);
              dataStat[0].push(element["count(d.ID_competence)"]);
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


function statLocality() {
  try {
      fetch("https://bojob.fr/api/offres/statLocality", {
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
              nom[1].push(element["nom_ville"]);
              dataStat[1].push(element["count(l.ID_stage)"]);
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


function statPromotion() {
  try {
      fetch("https://bojob.fr/api/offres/statPromotion", {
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


function statDuration() {
  try {
      fetch("https://bojob.fr/api/offres/statDuration", {
          method: "GET",
          headers: {
              "Content-Type": "application/json"
          },
      })
          .then(response => {

              return response.json();
          })
          .then(data => {
              nom[3].push(['Moins d\'un mois']);
              nom[3].push(['Entre 1 et 2 mois']);
              nom[3].push(['Entre 2 et 3 mois']);
              nom[3].push(['Plus de 3 mois']);
              
              dataStat[3].push(data[0]["moins_un"]);
              dataStat[3].push(data[0]["un_a_deux"]);
              dataStat[3].push(data[0]["deux_a_trois"]);
              dataStat[3].push(data[0]["plus_trois"]);
            graph(3);
          })

          .catch(error => {
              console.error('Erreur de requête fetch:', error);
          });
  } catch (error) {
      console.error('Erreur:', error);
  }
};

function statWishJob() {
  try {
      fetch("https://bojob.fr/api/offres/statWishJob", {
          method: "GET",
          headers: {
              "Content-Type": "application/json"
          },
      })
          .then(response => {

              return response.json();
          })
          .then(data => {
            let IDBox = ['p-eme','d-eme','t-eme'];
            let i = 0;
            data.forEach(element => {
              document.getElementById(IDBox[i]).innerHTML = element["nom_stage"]
              console.log(element["nom_stage"]);
              console.log(element["nb"]);
              i++;
            });
          })

          .catch(error => {
              console.error('Erreur de requête fetch:', error);
          });
  } catch (error) {
      console.error('Erreur:', error);
  }
};


function graph(i){
  new Chart(pieCanvas[i], {
    type: 'pie',
    data: {
      labels: nom[i],
      datasets: [{
        label: label[i],
        data: dataStat[i],
        backgroundColor: color,
        hoverOffset:40
      }]
    },
    options: {
      responsive: true,
      plugins: {
        title: {
          display: true,
          text:title[i],
          font: {
            size: 28
          }
        },
        legend:{
          labels:{
            font: {
              size: 18
            }
          }
        }
      }
    }
  });
}

statCompetence()
statLocality()
statPromotion()
statDuration()
statWishJob()