{extends file="views/templates/nav_foot.tpl"}

{block name="css"}offres{/block}

{block name="script"}offres{/block}

{block name="title"}Les offres{/block}
{block name="content"}
  <main>
    <h1>Chercher une offre</h1>
    <form id="form">
      <div class="search-container">
        <img src="images/icons/loupe.webp" alt="Loupe" id="searchButton">
        <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un job">
        <img src="images/icons/close.webp" alt="Close" id="resetButton" onclick="document.getElementById('form').reset()">
      </div>
    </form>
    <div class="add-job">
      <button id="Ajouter" onclick="AjouterOffre()" class="bodybtn">Ajouter une offre</button>
      <button id="Stats" class="bodybtn">Voir les statistiques</button>
    </div>
    <div id="cadre"></div>
    <div class="add-job">
      <button id="afficherPlus" onclick="AddMoreJob(5)" class="bodybtn">Afficher plus</button>
    </div>
  </main>
{/block}