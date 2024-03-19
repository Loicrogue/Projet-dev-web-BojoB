<?php
    require_once ('./Smarty/libs/Smarty.class.php');

    $smarty = new Smarty;
    $smarty->caching = true;
    $smarty->cache_lifetime = 120; # durée de vie du cache
    $smarty->template_dir = './templates';
    $smarty->compile_dir = './templates_c';
?>