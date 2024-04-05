//http://localhost/projet/maj/Projet-dev-web-main/api/favori/read

// URL de l'API
const apiUrl = 'http://http://localhost/projet/maj/Projet-dev-web-main/api/favori/read';

// Sélection de l'élément où les données seront affichées
const displayElement = document.getElementById('dataDisplay');

// Fonction pour récupérer les données de l'API et les afficher
async function fetchDataAndDisplay() {
    try {
        const response = await fetch(apiUrl);
        const data = await response.json();

        // Construction du HTML pour afficher les données
        let html = '<ul>';
        data.forEach(item => {
            html += `<li>ID favori: ${item.ID_favori}, ID stage: ${item.ID_stage}, ID utilisateur: ${item.ID_utilisateur}</li>`;
        });
        html += '</ul>';

        // Affichage des données dans l'élément sélectionné
        displayElement.innerHTML = html;
    } catch (error) {
        console.error('Erreur lors de la récupération des données:', error);
    }
}

// Appel de la fonction pour récupérer les données et les afficher
fetchDataAndDisplay();


