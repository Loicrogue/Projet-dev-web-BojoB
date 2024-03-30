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


// test


/*
fruitBasket = [
    { fruit: 'Apple', count: 2 },
    { fruit: 'Banana', count: 6 },
    { fruit: 'Mango', count: 3 },
];

getPieData = ƒ(a)

getPieData = d3.pie()
    .value((d) => d.count); // la fonction utilisée pour extraire la valeur de chaque objet

pieData = getPieData(fruitBasket)
{
    const width = 600;
    const height = 400;

    const svg = d3.create('svg')
        .attr('width', width)
        .attr('height', height);

    // On utilise la fonction d3.arc qui va s'occuper de
    // déssiner les arcs de cercle pour nous
    const arcCreator = d3.arc()
        .innerRadius(0)
        .outerRadius(height / 2)

    // une échelle pour la couleur, comme vu plus haut
    // (en utilisant une palette de couleur catégorielle)
    const colors = d3.scaleOrdinal()
        .domain(fruitBasket.map(d => d.fruit))
        .range(d3.schemePastel1)

    // un groupe pour centrer le camembert
    const pie = svg.append('g')
        .attr('transform', `translate(${height / 2}, ${height / 2})`)

    pie.selectAll('path')
        .data(pieData)
        .enter()
        .append('path') // Cette fois on utilise un chemin ('path') et non plus un 'rect' ou un 'circle'
        .attr('d', arcCreator) // La fonction responsable de dessiner le chemin pour les données actuelle
        .attr('fill', (d) => colors(d.data.fruit))
        .on('mouseover', (event, d) => {
            // On sélectionne le texte grace à sa classe
            // et on modifie la valeur d'opacité
            d3.select(`.text-${d.data.fruit}`)
                .attr('opacity', 1)
        })
        .on('mouseout', (event, d) => {
            // On sélectionne le texte grace à sa classe
            // et on modifie la valeur d'opacité
            d3.select(`.text-${d.data.fruit}`)
                .attr('opacity', 0);
        });

    // On ajoute un texte avec le nombre de fruit concerné pour chaque secteur
    // mais on définie l'opacité à 0
    // Cette opacité sera modifié (à 1) lors du survol sur le secteur correspondant
    pie.selectAll('text')
        .data(pieData)
        .enter()
        .append('text')
        // On met un nom de classe différent pour chaque texte, 
        // pour permettre de sélectionner le bon texte
        // dans les gestionnaire d'événement mouseover / mouseout
        .attr('class', (d) => `text-${d.data.fruit}`)
        // .centroid permet de trouver le centre de la tranche
        .attr('transform', d => `translate(${arcCreator.centroid(d)})`)
        .attr('text-anchor', 'middle')
        .attr('opacity', 0)
        .text((d) => `${d.data.count} ${d.data.fruit}s`)

    // On va également créer une légende
    // Pour cela, on va lié un tableau contenant le nom des fruits
    // avec des rectangles et des textes
    const legend = svg.append('g')
        .attr('transform', `translate(${height - 10})`)

    const rectWidth = 20

    // On va réutiliser l'échelle de couleurs, comme lors du dessin des secteurs
    legend.selectAll('rect')
        .data(pieData)
        .enter()
        .append('rect')
        .attr('x', 0)
        .attr('y', (d, i) => i * rectWidth)
        .attr('width', rectWidth)
        .attr('height', rectWidth)
        .attr('fill', (d) => colors(d.data.fruit));

    // les noms de fruits
    legend.selectAll('text')
        .data(pieData)
        .enter()
        .append('text')
        .attr('x', rectWidth * 1.5)
        .attr('y', (d, i) => i * rectWidth + rectWidth * 0.75)
        .text(d => d.data.fruit);

    return svg.node()
}*/



