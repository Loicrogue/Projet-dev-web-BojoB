<?php
    require ('./smartyHeader.php');

    $title = 'Postuler';
    $CSS_file = 'style_postuler';
    $script_JS = 'script';
    $content = '
    <div class="cont">
    <div>
      <h3 id="nomstage">Programmeur python</h3>
      <label id="nomentreprise">Chez Aztek<label>
    </div>

    <label">Description du poste</label>
    <p id="description"></p>
    <form id="form">
      <label>Lettre de motivation</label>
      <textarea type="text id="textarea" placeholder="..."></textarea>

      <label>CV*</label>
      <br>
      <input type="file">
      <div class="btn">
        <button type="submit" class="confirm">Confirmer</button>
        <button class="cancel" id="annuler" onclick="annuler()">Annuler</button>
      </div>
    </form>
  </div>';


    $smarty->assign('title', $title);
    $smarty->assign('CSS', $CSS_file);
    $smarty->assign('script', $script_JS);
    $smarty->assign('content', $content);

    $smarty->display('nav_foot.tpl');
?>