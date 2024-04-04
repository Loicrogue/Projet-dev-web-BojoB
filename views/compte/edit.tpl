{extends file="views/templates/nav_foot.tpl"}

{block name="css"}compte{/block}

{block name="script"}compte{/block}


{block name="title"}Éditer un compte{/block}
{block name="content"}
    <p id="edittitle"> titre a voir </p>
    <main>
        
        <form action="" method="POST" id="form_modif">
            <div class="cadre2">
                <div class="part1_modif">
                    <div>
                        <label for="nom">Nom</label>
                        <input type="text" name="nom" class="nom_modif_cree" id="name">
                    </div>
                    <div>
                        <label for="prenom">Prénom</label>
                        <input type="text" name="prenom" class="prenom_modif_cree" id="name2">
                    </div>
                    <div>
                        <label for="age">Age</label>
                        <input type="text" name="age" id="age">
                    </div>
                    <div>
                        <label for="email">Email</label>    
                        <input type="email" name="mail" id="email" autocomplete="on">
                    </div>
                    <div>
                        <label for="photo">Photo</label>
                        <input type="file" name="photo" id="photo">
                    </div>
                    <div>
                        <label for="mdp">Mot de passe</label>
                        <input type="password" id="mdp">
                    </div>
                    <div>
                        <label for="typeCompte">Type</label>
                        <select name="type_utilisateur" id="typeCompte">
                            <option value="0">Etudiant</option>
                            <option value="1">Pilote</option>
                        </select>
                    </div>
                    <div>
                        <label for="promotion">Promo</label>
                        <input type="number" name="promotion" id="promotion" min="0">
                    </div>
                </div>
                <div class="part2_modif">
                    <label for="description_modif">Description</label>
                    <textarea type="text" name="description_" id="description_modif" placeholder="Inserer votre texte..." rows="20"></textarea>
                
                    <div class="appliquer">
                        <button type="reset" id="supprimer">Supprimer</button>
                        <button type="reset" id="annuler" onclick="Annuler()">Annuler</button>
                        <button type="submit" id="confirmer">Confirmer</button>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>                                        <!-- Fin -->
{/block}