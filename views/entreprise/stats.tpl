{extends file="views/templates/nav_foot.tpl"}

{block name="css"}statEntreprise{/block}

{block name="script"}statEntreprise{/block}


{block name="content"}

<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>

<div class="charts">
    <div class="chart"><canvas id="secteur"></canvas></div>
    <div class="chart"><canvas id="ville"></canvas></div>
</div>
<div class="chart"><canvas id="candidature"></canvas></div>
{/block}