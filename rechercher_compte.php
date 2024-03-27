<?php
    require ('./smartyHeader.php');

    $title = 'Rechercher un compte';
    $CSS_file = 'style_rechercher_modifier';
    $script_JS = 'script_rechercher_modifier';
    $content = '<div class="sectioncontainer1"> <!-- Début -->
    <main>
        <form id="form_recherche">
            <div class="search-container">
                <img src="images/loupe.png" alt="Loupe" width="18px" height="18px" id="searchButton">
                <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un étudiant">
                <img src="images/close.png" alt="Close" width="12px" height="12px" id="resetButton">
            </div>

            <div class="cont1">
                <button id="Secteur">Filtre Secteur</button>
                <button id="Localite">Filtre Localité</button>
                <button id="Promotion">Filtre Promotion</button>
            </div>
        </form>
        <div class="addCompte">
            <button id="Ajouter" onclick="AddMoreCompte(5)">Ajouter un compte</button>
        </div>
        
        <div class="sectioncontainer2" id="sectioncontainer2">

            <div class="cadre1" id="1">
                <div class="part1_rechercher">
                    <div class="sous_part1_rechercher">
                        <img src="images/pilote.png" alt="Pilote" width="40px" height="40px" id="pilote">
                        <p id="nomPrenom">Prénom Nom</p>
                        <img src="images/crayon.png" alt="Crayon" width="25px" height="25px" id="crayon1" onclick="Modifier()">
                    </div>
                    <div class="sous_part1_rechercher">
                        <div>
                            <img src="images/profil.png" alt="Profil" id="profil">
                        </div>
            
                        <div class="sous_sous_part1_rechercher">
                            <div class="part_mail">
                                <img src="images/mail.png" alt="Mail" width="25px" height="25px" id="mail">
                                <p><input type="text" id="mail_rechercher" placeholder="prenom.nom@exemple.fr"></p>
                            </div>
                            <div>
                                <p><input type="text" id="age_rechercher" placeholder="age : 18 ans"></p>
                            </div>
                            <div>
                                <p><input type="text" id="type_rechercher" placeholder="ex : Pilote"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="part2_rechercher">
                    <label for="description_rechercher">Description</label>
                    <textarea id="description_rechercher" placeholder="Exemple de texte..." rows="10"></textarea>
                </div>
                <div class="part3_rechercher">
                    <img src="images/crayon.png" alt="Crayon" width="25px" height="25px" id="crayon2" onclick="Modifier()">
                </div>
            </div>
            
        </div>

    </main>
</div> <!-- Fin -->';


    $smarty->assign('title', $title);
    $smarty->assign('CSS', $CSS_file);
    $smarty->assign('script', $script_JS);
    $smarty->assign('content', $content);

    $smarty->display('nav_foot.tpl');
?>