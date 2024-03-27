<?php
    require ('./smartyHeader.php');

    $title = '';
    $CSS_file = 'style_rechercher_modifier';
    $script_JS = 'script_rechercher_modifier';
    $content = '<div class="sectioncontainer">                <!-- Début -->
    
    <p id="edittitle" titre a voir </p>
    <main>
        
        <form action="" method="POST" id="form_modif">
            <div class="cadre2">
                <div class="part1_modif">
                    <div>
                        <label for="nom">Nom</label>
                        <input type="text" class="nom_modif_cree" id="name">
                    </div>
                    <div>
                        <label for="prenom">Prénom</label>
                        <input type="text" class="prenom_modif_cree" id="name2">
                    </div>
                    <div>
                        <label for="age">Age</label>
                        <input type="text" id="age">
                    </div>
                    <div>
                        <label for="email">Email</label>    
                        <input type="email" id="email" autocomplete="on">
                    </div>
                    <div>
                        <label for="photo">Photo</label>
                        <input type="file" id="photo">
                    </div>
                    <div>
                        <label for="mdp">Mot de passe</label>
                        <input type="password" id="mdp">
                    </div>
                    <div>
                        <label for="typeCompte">Type de compte</label>
                        <input type="text" id="typeCompte">
                    </div>
                </div>
                <div class="part2_modif">
                    <label for="description_modif">Description</label>
                    <textarea type="text" id="description_modif" placeholder="Inserer votre texte..." rows="20"></textarea>
                
                    <div class="appliquer">
                        <button type="reset" id="supprimer">Supprimer</button>
                        <button type="reset" id="annuler" onclick="Annuler()">Annuler</button>
                        <button type="submit" id="confirmer">Confirmer</button>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>                                        <!-- Fin -->';


    $smarty->assign('title', $title);
    $smarty->assign('CSS', $CSS_file);
    $smarty->assign('script', $script_JS);
    $smarty->assign('content', $content);

    $smarty->display('nav_foot.tpl');
?>