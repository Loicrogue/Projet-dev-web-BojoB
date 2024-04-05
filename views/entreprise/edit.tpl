{extends file="views/templates/nav_foot.tpl"}

{block name="css"}editentreprise{/block}

{block name="script"}entreprise{/block}


{block name="title"}Éditer une entreprise{/block}
{block name="content"}
  <div class="sectioncontainer">
    <!-- Début -->
    <main>
      <h2 id="edittitle"></h2>
      <form id="form_modif" action="https://bojob.fr/api/entreprises/update" method="post">
        <div class="cadre">
          <div class="part1">
            <div class="center">
              <div class="wrap">
                <label for="name">Nom</label>
                <input type="text" name="Nom" id="name" class="editinput">
              </div>
              <div class="wrap">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="editinput">
              </div>
              <div class="wrap">
                <label for="address">Adresse</label>
                <input type="text" name="adresse" id="address" class="editinput">
              </div>
              <div class="wrap">
                <label for="city">Ville</label>
                <select type="text" name="ville" id="ville" class="editinput">
                </select>
              </div>
              <div class="wrap">
                <label for="website">Site web</label>
                <input type="text" name="site" id="website" class="editinput">
              </div>
            </div>
            <div class="center">
              <div class="align-left">
                <label for="logo">Logo</label>
                <input type="file" name="logo" id="logo" class="fileinput">
              </div>
              <div class="align-left">
                <label for="banner">Bannière</label>
                <input type="file" name="banniere" id="banner" class="fileinput">
              </div>
            </div>
            <div class="center">
              <div class="wrap">
                <label for="secteur">Secteur</label>
                <select type="text" name="secteur" id="secteur" class="editinput">
                </select>
              </div>
              <div class="wrap">
                <label for="collab">Collaborateurs</label>
                <input type="text" name="collaborateur" id="collab" class="editinput">
              </div>
              <div class="wrap">
                <label for="creationdate">Année de création</label>
                <input type="text" name="creation" id="creationdate" class="editinput">
              </div>
              <div class="wrap">
                <label for="revenue">Chiffre d'affaires</label>
                <input type="text" name="CA" id="revenue" class="editinput">
              </div>
              <div class="wrap">
                <label for="eval" id="evallabel">Note initiale</label>
                <input type="number" name="note" id="eval" class="editinput" min="0" max="5">
              </div>
            </div>
          </div>
          <div class="part2">
            <div class="descriptioncontainer">
              <label for="description2">Description</label>
              <textarea type="text" name="description" id="description2" placeholder="Insérez votre texte..."></textarea>
            </div>

            <div class="appliquer">
              <button type="reset" id="supprimer">Supprimer</button>
              <button type="reset" id="annuler">Annuler</button>
              <button type="submit" id="confirmer">Confirmer</button>
            </div>
          </div>
        </div>
      </form>
    </main>
  </div> <!-- Fin -->
{/block}