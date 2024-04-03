<?php
    require ('./smartyHeader.php');

    $title = 'Trouver un job';
    $CSS_file = 'style_find_job';
    $script_JS = 'script_job';
    $content = '
    <form>
      <div class="search-container">
        <img src="images/loupe.png" alt="Loupe" id="searchButton">
        <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un job">
        <img src="images/close.png" alt="Close" id="resetButton" type="reset">
      </div>
    </form>
    <div class="add-job">
      <button id="Ajouter" onclick="AddMoreJob(5)">Ajouter un job</button>
    </div>
    <div id="cadre"></div>
    ';


    $smarty->assign('title', $title);
    $smarty->assign('CSS', $CSS_file);
    $smarty->assign('script', $script_JS);
    $smarty->assign('content', $content);

    $smarty->display('nav_foot.tpl');
?>