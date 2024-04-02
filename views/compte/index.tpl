{extends file="views/templates/nav_foot.tpl"}

{block name="css"}compte{/block}

{block name="script"}compte{/block}


{block name="content"}
    <main>
        <h1>Chercher un compte</h1>
        <form id="form_recherche">
            <div class="search-container">
                <img src="images/icons/loupe.png" alt="Loupe" width="18px" height="18px" id="searchButton">
                <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un étudiant">
                <img src="images/icons/close.png" alt="Close" width="12px" height="12px" id="resetButton">
            </div>

            <div class="cont1">
                <button id="Secteur">Filtre Secteur</button>
                <button id="Localite">Filtre Localité</button>
                <button id="Promotion">Filtre Promotion</button>
            </div>
        </form>

        <div class="addCompte">
        <button aria-expanded="false" type="button" onclick="ModifCompte(`add`, null)" class="" id="addbtn"> creer compte </button>
        </div>
        
        <div class="sectioncontainer2" id="sectioncontainer2">
        </div>

        <div class="addCompte">
            <button id="Ajouter" onclick="AddMoreCompte(5)">Afficher plus</button>
        </div>

    </main>
</div> <!-- Fin -->';
{/block}