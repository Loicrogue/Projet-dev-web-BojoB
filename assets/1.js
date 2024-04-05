<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Codes Postaux</title>
</head>
<body>
    <label for="codePostal">Code postal:</label>
    <input type="text" id="codePostal" oninput="getVilleByCodePostal()" />
    
    <label for="ville">Ville:</label>
    <input type="text" id="ville" disabled />

    <script>
        function getVilleByCodePostal() {
            let codePostalInput = document.getElementById('codePostal');
            let villeInput = document.getElementById('ville');

            let codePostal = codePostalInput.value;

            if (!codePostal) {
                villeInput.value = ''; // Effacer le champ de la ville si le code postal est vide
                return;
            }

            let apiUrl = `https://apicarto.ign.fr/api/codes-postaux/communes/${codePostal}`;

            fetch(apiUrl)
                .then(response => response.json())
                .then(data => {
                    // Assuming the API response contains a property 'nomCommune' for the city name
                    let ville = data.nomCommune;

                    // Update the Ville input field
                    villeInput.value = ville;
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                    alert('Une erreur s\'est produite lors de la recherche de la ville.');
                });
        }
    </script>
</body>
</html>