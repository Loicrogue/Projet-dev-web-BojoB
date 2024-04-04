<?php
class Logout extends Controller
{
    public function index()
    {
        header("Access-Control-Allow-Origin: *"); // ressource accessible par n'importe quelle origine.
        // session_start();
        $this->render("index");
    }
}