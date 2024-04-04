{extends file="views/templates/nav_foot.tpl"}

{block name="css"}statEntreprise{/block}

{block name="title"}Statistiques des entreprises{/block}
{block name="content"}

<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script src="/assets/statEntreprise.js" defer></script>

<main>
<h1>Statistiques des entreprises</h1>
<div class="charts">
    <div class="chart"><canvas id="secteur"></canvas></div>
    <div class="chart"><canvas id="ville"></canvas></div>
</div>
</main>

{/block}