<?php
    require ('./smartyHeader.php');

    $title = 'Le titre en haut de la page';
    $CSS_file = 'style_compte';
    $script_JS = 'script_compte';
    $content = '<div class="sectioncontainer"> <!-- Début -->
    <main>
        <h2>Rechercher un compte</h2>

        <form id="form_recherche">
            <div class="search-container">
                <img src="images/loupe.png" alt="Loupe" width="18px" height="18px" id="searchButton">
                <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un étudiant">
                <img src="images/close.png" alt="Close" width="12px" height="12px" id="resetButton">
            </div>

            <div class="cont1">
                <button id="Secteur">Filtre Secteur</button>
                <button id="Localite">Filtre Localité</button>
                <button id="Promotion">Filtre Promotion</button>
            </div>
        </form>
        <div class="addCompte">
            <button id="Ajouter" onclick="Ajouter()">Ajouter un compte</button>
        </div>
        
        <div class="sectioncontainer" id="sectioncontainer">
            
        </div>

    </main>
</div> <!-- Fin -->';


    $smarty->assign('title', $title);
    $smarty->assign('CSS', $CSS_file);
    $smarty->assign('script', $script_JS);
    $smarty->assign('content', $content);

    $smarty->display('nav_foot.tpl');
?>