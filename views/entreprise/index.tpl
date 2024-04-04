{extends file="views/templates/nav_foot.tpl"}

{block name="css"}entreprise{/block}

{block name="script"}entreprise{/block}

{block name="title"}Les entreprises{/block}

{block name="content"}
 
  <main>
  <h1>Chercher une entreprise</h1>
  <form class="filters" id="form">
    <div class="search-container">
      <img src="/images/icons/loupe.webp" draggable="false" alt="Loupe" id="searchButton">
      <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un job">
      <img src="/images/icons/cross.webp" draggable="false" alt="Croix" id="resetButton"
        onclick="document.getElementById('form').reset()">
    </div>
    <div id="filters" class="filters">
      <div class="filter">
        <label name="secteur">Secteur</label>
        <select name="secteur" id="secteur" class="combobox">
        </select>
      </div>
      <div class="filter">
        <label name="localite">Localité</label>
        <select name="localite" id="ville" class="combobox">
        </select>
      </div>
      <div class="filter">
        <label name="note">Note</label>
        <select name="note" id="note" class="combobox">
        </select>
      </div>
    </div>
  </form>
  
  <div>
  <button aria-expanded="false" type="button" onclick="ModifEntreprise('add', null)" class="hidden" id="addbtn">
    Ajouter entreprise
  </button>
  <button id="Stats" class="addbtn">Voir les statistiques</button>
</div>
  <div class="sectioncontainer" id="sectioncontainer">

  </div>

  <button type="button" onclick="AddMoreEntreprise(5)" class="addbtn" id="showmorebtn">
    Afficher plus d'entreprises
  </button>
  </main>
{/block}