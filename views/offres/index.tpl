{extends file="views/templates/nav_foot.tpl"}

{block name="css"}offres{/block}

{block name="script"}offres{/block}


{block name="content"}
    <form>
      <div class="search-container">
        <img src="images/loupe.png" alt="Loupe" id="searchButton">
        <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un job">
        <img src="images/close.png" alt="Close" id="resetButton" type="reset">
      </div>
    </form>
    <div class="add-job">
      <button id="Ajouter" onclick="AddMoreJob(5)">Ajouter un job</button>
      <button id="Stats" class="statbtn" href="google.fr">Voir les statistiques</button>
    </div>
    <div id="cadre"></div>
{/block}