{extends file="views/templates/nav_foot.tpl"}

{block name="css"}statEntreprise{/block}

{block name="script"}statEntreprise{/block}


{block name="content"}
    <main>

        <div class="position">

            <div class="simple-bar-chart" id="graph">
                <h2 class="titre">Secteurs d'activités des entreprises</h2>
                <div class="position"></div>
            </div>
        </div>



        <div class="position1">
            <div class="simple-bar-chart" id="graph1">
                <h2 class="titre1">Présence des entreprises par ville</h2>
                <div class="position1"></div>
            </div>
        </div>


        <div class="position2">
            <div class="simple-bar-chart" id="graph2">
                <h2 class="titre2">Entreprises ayant les annonces les plus sollicités</h2>
                <div class="position2"></div>
            </div>
        </div>

    </main>
{/block}