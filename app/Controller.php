<?php
abstract class Controller
{
    public function render(string $fichier, array $data = [])
    {
        extract($data);

        // On démarre le buffer
        //ob_start();

        // Inistialisation de Smarty (moteur de template)
        require_once ('Smarty/libs/Smarty.class.php');

        $smarty = new Smarty;
        $smarty->caching = true;
        $smarty->cache_lifetime = 1; # 120 secondes
        $smarty->template_dir = 'views/templates';
        $smarty->compile_dir = 'views/templates_c';

        $smarty->display(ROOT . "views/" . strtolower(get_class($this)) . "/" . $fichier . ".tpl");

        //$content = ob_get_clean();

        //require_once(ROOT.'views/layouts/default.php');
    }
}