<?php
class Login extends Controller
{
    public function index()
    {
        header("Access-Control-Allow-Origin: *"); // ressource accessible par n'importe quelle origine.
        // session_start();
        $this->render("index");
    }
    public function mdpoublie()
    {
        header("Access-Control-Allow-Origin: *"); // ressource accessible par n'importe quelle origine.
        // session_start();
        $this->render("mdpoublie");
    }
}