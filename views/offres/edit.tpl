{extends file="views/templates/nav_foot.tpl"}

{block name="css"}editOffres{/block}

{block name="script"}editOffres{/block}

{block name="title"}Éditer une offre{/block}
{block name="content"}
  <form id="#form">
    <div class="cont">

      <div class="haut">
        <input type="text" id="nomOffre" placeholder="Nom de l'offre*">
        <input type="text" id="nomEntreprise" placeholder="Nom de l'entreprise*">
      </div>

      <label for="description">Description du poste*</label>
      <textarea rows="6" type="text" id="description"></textarea>

      <label id="baniere" for="flag">Bannière</label>
      <input type="file" id="flag">

      <label>Promotion voulue*</label>
      <div id="prom">
        <div class="prom-col">
          <div>
            <input type="checkbox" id="A1I" />
            <label for="A1I">A1 info</label>
          </div>

          <div>
            <input type="checkbox" id="A2I" />
            <label for="A2I">A2 info</label>
          </div>
        </div>

        <div class="prom-col">
          <div>
            <input type="checkbox" id="A1B" />
            <label for="A1B">A1 BTP</label>
          </div>

          <div>
            <input type="checkbox" id="A2B" />
            <label for="A2B">A2 BTP</label>
          </div>

          <div>
            <input type="checkbox" id="A3B" />
            <label for="A3B">A3 BTP</label>
          </div>
        </div>
      </div>

      <label for="secteur">Secteur*</label>
      <select id="secteur" name="secteur">
        <option value="choose">- Choisissez le secteur -</option>
        <option value="1">- Choisissez le secteur -</option>
        <option value="2">- Choisissez le secteur -</option>
      </select>

      <label for="lieu">Lieu*</label>
      <select id="lieu" name="lieu">
        <option value="choose">- Choisissez l\'addresse -</option>
        <option value="1">- Choisissez l\'addresse -</option>
        <option value="2">- Choisissez l\'addresse -</option>
      </select>

      <label for="salaire">Salaire</label>
      <textarea rows="1" type="text" id="salaire"></textarea>

      <div class="btn">
        <button type="submit" class="confirm">Confirmer</button>
        <button id="cancel" class="cancel">Annuler</button>
      </div>

    </div>
  </form>
{/block}