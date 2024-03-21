<?php
    require ('./smartyHeader.php');

    $title = 'Chercher un job';
    $CSS_file = 'style_t';
    $script_JS = 'script';
    $content = '
    <form>
      <div class="search-container">
        <img src="images/loupe.png" alt="Loupe" id="searchButton">
        <input type="text" id="searchInput" autocomplete="off" placeholder="Chercher un job">
        <img src="images/close.png" alt="Close" id="resetButton" type="reset">
      </div>
    </form>
    <br>
    <button aria-expanded="false" type="button" onclick="ModifEntreprise("add", null)" class="hidden" id="addbtn">
      Ajouter entreprise
    </button>
    <br>
    <div class="sectioncontainer" id="sectioncontainer">

    </div>';


    $smarty->assign('title', $title);
    $smarty->assign('CSS', $CSS_file);
    $smarty->assign('script', $script_JS);
    $smarty->assign('content', $content);

    $smarty->display('nav_foot.tpl');
?>