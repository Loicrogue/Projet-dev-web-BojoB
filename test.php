<?php
    require ('./smartyHeader.php');

    $title = 'Le titre en haut de la page';
    $CSS_file = 'style_postuler';
    $script_JS = 'script';
    $content = '<div class="cont">
    <div>
      <h3>Programmeur python</h3>
      <label>Chez Aztek</label>
    </div>

    <label>Description du poste</label>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptate, cum ea obcaecati beatae !</p>

    <label>Lettre de motivation</label>
    <textarea type="text" placeholder="..."></textarea>

    <label>CV*</label>
    <br>
    <input type="file">
    <div class="btn">
      <button class="confirm">Confirmer</button>
      <button class="cancel">Annuler</button>
    </div>
  </div>';


    $smarty->assign('title', $title);
    $smarty->assign('CSS', $CSS_file);
    $smarty->assign('script', $script_JS);
    $smarty->assign('content', $content);

    $smarty->display('nav_foot.tpl');
?>