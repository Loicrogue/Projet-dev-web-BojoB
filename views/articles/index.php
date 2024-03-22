<!DOCTYPE html>
<html lang=fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
</head>

<body>
    <h1>IBDIOAZBDIOAZB</h1>
    <?php foreach ($articles as $article): ?>
        <h2><a href="lire/<?= $article['ID_entreprise'] ?>">
                <?= $article["nom_entreprise"] ?>
            </a></h2>
    <?php endforeach; ?>
</body>

</html>