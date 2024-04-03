let pieCanvas = [
  document.getElementById('competence'),
  document.getElementById('locality'),
  document.getElementById('promotion'),
  document.getElementById('duration')
];

let data = [
  [10, 2, 3, 16],
  [1, 2, 13, 6],
  [6, 5, 3, 1],
  [5, 2, 8, 6]
];

let nom = [
  ['Guillaume', 'Python', 'JS','fzgdfggfgerge rrge rgrreg'],
  ['Guillaume', 'Python', 'JS','fzgdfggfgerge rrge rgrreg'],
  ['Guillaume', 'Python', 'JS','fzgdfggfgerge rrge rgrreg'],
  ['Guillaume', 'Python', 'JS','fzgdfggfgerge rrge rgrreg']
];

let title = [
  'Titre',
  'Titre',
  'Titre',
  'Titre'
];

let label = [
  '% de vote',
  '% de vote',
  '% de vote',
  '% de vote'
];


for (let i = 0; i < 4; i++) {
  console.log(i)
  new Chart(pieCanvas[i], {
    type: 'pie',
    data: {
      labels: nom[i],
      datasets: [{
        label: label[i],
        data: data[i],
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