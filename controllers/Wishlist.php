<?php
class Wishlist extends Controller{
    public function index(){
        $this->checkIfLoggedIn();
        $this->render("index");
    }
}