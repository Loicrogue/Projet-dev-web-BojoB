<div class="menu phone" id="menu">
  <a href="/">🔎Entreprise</a>
  <a href="#">🔎Job</a>
  <a href="#">🔎Profil</a>
  <a href="#">💾Offres</a>
</div>
</header>
<div class="sectioncontainer"> <!-- Début -->
  <main>
    <h2 id="edittitle"></h2>
    <form id="form_modif" action="http://bojob.fr/api/entreprises/update" method="post">
      <div class="cadre">
        <div class="part1">
          <div class="center">
            <div class="wrap">
              <label for="name">Nom</label>
              <input type="text" id="name" class="editinput">
            </div>
            <div class="wrap">
              <label for="email">Email</label>
              <input type="email" id="email" class="editinput">
            </div>
            <div class="wrap">
              <label for="address">Adresse</label>
              <input type="text" id="address" class="editinput">
            </div>
            <div class="wrap">
              <label for="city">Ville</label>
              <input type="text" id="city" class="editinput">
            </div>
            <div class="wrap">
              <label for="website">Site web</label>
              <input type="text" id="website" class="editinput">
            </div>
          </div>
          <div class="center">
            <div class="align-left">
              <label for="logo">Logo</label>
              <input type="file" id="logo" class="fileinput">
            </div>
            <div class="align-left">
              <label for="banner">Bannière</label>
              <input type="file" id="banner" class="fileinput">
            </div>
          </div>
          <div class="center">
            <div class="wrap">
              <label for="secteur">Secteur</label>
              <input type="text" id="secteur" class="editinput">
            </div>
            <div class="wrap">
              <label for="collab">Collaborateurs</label>
              <input type="text" id="collab" class="editinput">
            </div>
            <div class="wrap">
              <label for="creationdate">Année de création</label>
              <input type="text" id="creationdate" class="editinput">
            </div>
            <div class="wrap">
              <label for="revenue">Chiffre d'affaires</label>
              <input type="text" id="revenue" class="editinput">
            </div>
          </div>
        </div>
        <div class="part2">
          <div class="descriptioncontainer">
            <label for="description2">Description</label>
            <textarea type="text" id="description2" placeholder="Insérez votre texte..."></textarea>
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