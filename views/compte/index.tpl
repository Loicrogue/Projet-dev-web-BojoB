{extends file="views/templates/nav_foot.tpl"}

{block name="css"}compte{/block}

{block name="script"}compte{/block}


{block name="title"}Les comptes{/block}
{block name="content"}
    <main>
        <h1>Chercher un compte</h1>
        <form id="form_recherche">
            <div class="search-container">
                <img src="images/icons/loupe.webp" alt="Loupe" width="18" height="18" id="searchButton">
                <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un étudiant">
                <img src="images/icons/close.webp" alt="Close" width="12" height="12" id="resetButton" onclick="document.getElementById('form_recherche').reset()">
            </div>
            <div id="filters" class="filters">
                <div class="filter">
                    <label for="centre" id="centrelabel" class="">Centre</label>
                    <select name="centre" id="centre" class="combobox">
                    </select>
                </div>
                <div class="filter">
                    <label for="promos" id="promolabel" class="">Promotion</label>
                    <select name="promo" id="promos" class="combobox">
                    </select>
                </div>
                <div class="filter">
                    <label for="typeuser">Type d'utilisateur</label>
                    <select name="typeuser" id="typeuser" class="combobox">
                    </select>
                </div>
            </div>
        </form>

        <div class="addCompte">
            <button aria-expanded="false" type="button" onclick="ModifCompte(`add`, null)" class="createCompte" id="addbtn">
                Créer compte </button>
        </div>

        <div class="sectioncontainer2" id="sectioncontainer2">
        </div>

        <div class="addCompte">
            <button id="Ajouter" onclick="AddMoreCompte(5)">Afficher plus</button>
        </div>

    </main>
     <!-- Fin -->
{/block}