<?php
class Entreprise extends Controller{
    public function index(){
        $this->render("index");
    }
    public function edit(){
        $this->render("edit");
    }
}