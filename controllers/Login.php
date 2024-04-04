<?php
class Login extends Controller
{
    public function index()
    {
        header("Access-Control-Allow-Origin: *"); // ressource accessible par n'importe quelle origine.
        
        session_start();
        var_dump($_SESSION);
        $this->render("index");
    }
}