  {extends file="views/templates/nav_foot.tpl"}

  {block name="css"}postuler{/block}
  
  {block name="script"}editOffres{/block}
  
  
  {block name="content"}
    <div class="cont">
    <div>
      <h3>Programmeur python</h3>
      <label>Chez Aztek</label>
    </div>

    <label>Description du poste</label>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptate, cum ea obcaecati beatae !</p>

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