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


    // constructeur
    public function __construct($param)
    {


        parent::__construct();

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
            "type_utilisateur"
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


    public function create()
    {

        $this->req = '';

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







