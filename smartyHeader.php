<?php
    require_once ('./Smarty/libs/Smarty.class.php');

    $smarty = new Smarty;
    $smarty->caching = true; 
    $smarty->cache_lifetime = 1; # 120 secondes
    $smarty->template_dir = './templates';
    $smarty->compile_dir = './templates_c';
?>