<?php
session_start();
//var_dump($_SESSION);
require_once("./class/BdBase.php");

class Authentication extends BdBase 
{

    private $username;
    private $password;
    private $req;
    private $data;


    public function __construct()
    {
        parent::__construct();

        header("Content-type: text/plain");
    }

    public function connexion()
    {
        if (!isset($_POST["login"])) {
            exit(0);
        }

        if (!isset($_POST["password"])) {
            exit(0);
        }

        $this->username = $_POST["login"];
        $this->password = $_POST["password"]; // voir password_hash pour cryptage.


        if ($this->Login()) {
            //$_SESSION['user'] = true;
            // Authentification reussie, vous pouvez rediriger l'utilisateur vers une page securisee, par exemple.
            $_SESSION['login'] = $this->username;
            //var_dump($_SESSION);
            //var_dump($_POST);

            //echo $_SESSION['ID_User'];
            //var_dump($_SESSION['login']); 
            
            return true;

        } else {
            // Authentification echouee
            //$_SESSION['user'] = false;
            
            return false;
        }
        //Login($this->username, $this->password);
    }


    private function Login() {
        $this->req = "SELECT * FROM utilisateur WHERE login=:username;";
        
        $stmt = $this->conn->prepare($this->req);
        $stmt->execute(array(':username' => $this->username));
        
        // Verifier s'il y a un utilisateur avec ce nom d'utilisateur
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            return false; // Aucun utilisateur trouve avec ce nom d'utilisateur
        }
    
        // Verifier si le mot de passe est correct
        if ($user['Mot_de_passe'] == $this->password) {
            $this->data = $user;
            //$_SESSION['ID_User'] = $stmt->fetch()["ID_utilisateur"];
            

            return true; // Authentification reussie
        } else {
            return false; // Mot de passe incorrect
        }
    }
}



