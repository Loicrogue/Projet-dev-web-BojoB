<?php
class Offres extends Controller{
    public function index(){
        $this->checkIfLoggedIn();
        $this->render("index");
    }
    public function edit(){
        $this->checkIfLoggedIn();
        $this->render("edit");
    }
    public function postuler(){
        $this->checkIfLoggedIn();
        $this->render("postuler");
    }
    public function stats(){
        $this->checkIfLoggedIn();
        $this->render("stats");
    }
}