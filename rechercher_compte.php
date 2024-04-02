<?php
    require ('./smartyHeader.php');

    $title = 'Rechercher un compte';
    $CSS_file = 'style_rechercher_modifier';
    $script_JS = 'script_rechercher_modifier';
    $content = '<div class="sectioncontainer1"> <!-- Début -->
    <main>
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
            <button id="Ajouter" onclick="AddMoreCompte(5)">Ajouter un compte</button>
        </div>

        <div class="addCompte">
        <button aria-expanded="false" type="button" onclick="ModifCompte(`add`, null)" class="hidden" id="addbtn">
        creer compte
      </button>
        </div>
        
        <div class="sectioncontainer2" id="sectioncontainer2">

            
            
        </div>

    </main>
</div> <!-- Fin -->';


    $smarty->assign('title', $title);
    $smarty->assign('CSS', $CSS_file);
    $smarty->assign('script', $script_JS);
    $smarty->assign('content', $content);

    $smarty->display('nav_foot.tpl');
?>