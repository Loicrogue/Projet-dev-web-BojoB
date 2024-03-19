<?php
    require_once ('./Smarty/libs/Smarty.class.php');

    $smarty = new Smarty;
    $smarty->caching = true;
    $smarty->cache_lifetime = 1; # durée de vie du cache en secondes
    $smarty->template_dir = './templates';
    $smarty->compile_dir = './templates_c';
?>