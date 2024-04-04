  {extends file="views/templates/nav_foot.tpl"}

  {block name="css"}postuler{/block}
  
  {block name="script"}editOffres{/block}
  
  
  {block name="content"}
    <div class="cont">
    <div>
      <h3 id="nomstage">Programmeur python</h3>
      <label id="nomentreprise">Chez Aztek<label>
    </div>

    <label">Description du poste</label>
    <p id="description"></p>
    <form id="form">
      <label>Lettre de motivation</label>
      <textarea type="text id="textarea" placeholder="..."></textarea>

    <label>Lettre de motivation</label>
    <textarea type="text" placeholder="..."></textarea>

    <label>CV*</label>
    <br>
    <input type="file">
    <div class="btn">
      <button class="confirm">Confirmer</button>
      <button class="cancel">Annuler</button>
    </div>
  </div>
  {/block}
