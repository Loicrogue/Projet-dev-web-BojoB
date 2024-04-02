<?php
class Entreprise extends Controller{
    public function index(){
        $this->checkIfLoggedIn();
        $this->render("index");
    }
    public function edit(){
        $this->checkIfLoggedIn();
        $this->render("edit");
    }
}