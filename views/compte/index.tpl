{extends file="views/templates/nav_foot.tpl"}

{block name="css"}compte{/block}

{block name="script"}compte{/block}


{block name="title"}Les comptes{/block}
{block name="content"}
    <main>
        <h1>Chercher un compte</h1>
        <form id="form_recherche">
            <div class="search-container">
                <img src="images/icons/loupe.webp" alt="Loupe" width="18px" height="18px" id="searchButton">
                <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un étudiant">
                <img src="images/icons/close.webp" alt="Close" width="12px" height="12px" id="resetButton">
            </div>
            <div id="filters" class="filters">
                <div class="filter">
                    <label name="centre" id="centrelabel" class="">Centre</label>
                    <select name="centre" id="centre" class="combobox">
                    </select>
                </div>
                <div class="filter">
                    <label name="promo" id="promolabel" class="">Promotion</label>
                    <select name="promo" id="promo" class="combobox">
                    </select>
                </div>
                <div class="filter">
                    <label name="typeuser">Type d'utilisateur</label>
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
    </div> <!-- Fin -->
{/block}