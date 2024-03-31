<?php

require_once ("./class/BdBase.php");

class Compte extends BdBase
{

    // variable

    private $req;
    private $data;
    private $type_utilisateur;
    private $ID_utilisateur;
    private $nom;
    private $prenom;
    private $age;
    private $password;
    private $mail;
    private $description_;
    private $cheminImg;
    private $ID_promo;
    private $login;


    // constructeur
    public function __construct($param)
    {


        parent::__construct();
        ;
        $data = array(
            "prenom",
            "ID_promo",
            "description_",
            "cheminImg",
            "password",
            "ID_utilisateur",
            "nom",
            "mail",
            "age",
            "type_utilisateur",
            "login"
        );

        foreach ($data as $element) {
            if (isset ($_POST[$element])) {
                $this->{$element} = $_POST[$element];
            }
        }
    }



    // méthode de requete
    public function Read()
    {

        $this->req = "SELECT * from utilisateur";

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function createEtudiant()
    {

        $this->req = "INSERT INTO Utilisateur 
        (login_, Mot_de_passe, age, prenom, nom, mail, description_, chemin_img, type_utilisateur, ID_promo) 
        VALUES 
        (:login_, :mot_de_passe, :age, :prenom, :nom, :mail, :description_, :chemin_img, :type_utilisateur, :ID_promo);";

        $stmt = $this->conn->prepare($this->req);

        $this->type_utilisateur = intval($this->type_utilisateur);
        $this->age = intval($this->age);
        $this->ID_promo = intval($this->ID_promo);

        /*
                var_dump($this->login);
                var_dump($this->type_utilisateur);
                var_dump($this->nom);
                var_dump($this->prenom);
                var_dump($this->age);
                var_dump($this->password);
                var_dump($this->mail);
                var_dump($this->description_);
                var_dump($this->cheminImg);
                var_dump($this->ID_promo);
        */

        $stmt->bindValue(':login_', $this->login);
        $stmt->bindValue(':mot_de_passe', $this->password);
        $stmt->bindValue(':age', $this->age);
        $stmt->bindValue(':prenom', $this->prenom);
        $stmt->bindValue(':nom', $this->nom);
        $stmt->bindValue(':mail', $this->mail);
        $stmt->bindValue(':description_', $this->description_);
        $stmt->bindValue(':chemin_img', $this->cheminImg);
        $stmt->bindValue(':type_utilisateur', $this->type_utilisateur);
        $stmt->bindValue(':ID_promo', $this->ID_promo);

        $this->prepaRequete($stmt);
        return $this->data;
    }

    public function createPilote()
    {

        $this->req = "INSERT INTO Utilisateur (
            ID_utilisateur,
            login,
            Mot_de_passe,
            prenom,
            nom,
            mail,
            description_,
            chemin_img,
            type_utilisateur,
            ID_promo
        ) 
        VALUES 
        (6, 'jAABBAane_smith', 'securAAABBepass456', 'JaAAABBne', 'SmAAAiBBth', 'jane.smiBBtaaah@mail.com', 'Expert eBBn AAAanalyse financière.', 'jane_imAABBg.png', 1, null);
        
        insert into gere (ID_utilisateur, ID_promo)
        values (6, 2);";

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function updateEtudiant()
    {
        var_dump("aa", $this->type_utilisateur);
        $this->req = "UPDATE Utilisateur
        SET
        prenom = :prenom,
        nom = :nom,
        age = :age,
        Mot_de_passe = :mot_de_passe,
        mail = :mail,
        description_ = :description_,
        chemin_img = :cheminImg,
        ID_promo = :ID_promo,
        type_utilisateur = :type_utilisateur

        WHERE ID_utilisateur = :ID_utilisateur 
        and type_utilisateur = :type_utilisateur;";

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':type_utilisateur', $this->type_utilisateur);
        $stmt->bindParam(':ID_utilisateur', $this->ID_utilisateur);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':prenom', $this->prenom);
        $stmt->bindParam(':age', $this->age);
        $stmt->bindParam(':mot_de_passe', $this->password);
        $stmt->bindParam(':mail', $this->mail);
        $stmt->bindParam(':description_', $this->description_);
        $stmt->bindParam(':cheminImg', $this->cheminImg);
        $stmt->bindParam(':ID_promo', $this->ID_promo);

        $this->prepaRequete($stmt);
    }

    public function updatePilote()
    {  // requete a ajuster dans votre cas
        $this->req = '';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function evaluate()
    {

        $this->req = '';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function delete()
    {

        $this->req = '';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }



    public function stat()
    { // cette requete a 3 version, voir requete sql

        $this->req = '';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }



    // méthode appelé par la méthode requete afin de fonctionner.
    public function prepaRequete($stmt)
    {

        $stmt->execute(); // execution de la requete.

        $this->data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
    }
}







