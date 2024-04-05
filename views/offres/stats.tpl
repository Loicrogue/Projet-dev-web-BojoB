{extends file="views/templates/nav_foot.tpl"}

{block name="css"}statOffres{/block}

{block name="title"}Statistiques des offres{/block}
{block name="content"}
  <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
  <script src="/assets/statOffres.js" defer></script>
   <div class="sectioncontainer">                <!-- Début -->
      <h1>Statistiques</h1>
      <h2>Les offres les plus appréciées</h2>
      <div id="podium">
        <div id="d-eme">2eme</div>
        <div id="p-eme">1er</div>
        <div id="t-eme">3eme</div>
      </div>
    
      <div class="charts">
        <div class="chart"><canvas id="competence"></canvas></div>
        <div class="chart"><canvas id="locality"></canvas></div>
      </div>
      
      <div class="charts">
        <div class="chart"><canvas id="promotion"></canvas></div>
        <div class="chart"><canvas id="duration"></canvas></div>
      </div>

    </div>                                        <!-- Fin -->
  {/block}