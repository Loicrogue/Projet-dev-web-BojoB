<?php
class Login extends Controller{

    public function render(string $fichier, array $data = []){
        extract($data);

        // On démarre le buffer
        ob_start();

        require_once(ROOT."views/".strtolower(get_class($this))."/".$fichier.".php");

        $content = ob_get_clean();

        require_once(ROOT.'views/layouts/login.php');
    }
    
    public function index(){
        $this->render("index");
    }
}