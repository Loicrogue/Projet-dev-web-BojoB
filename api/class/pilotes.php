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
    private $promo;


    // constructeur
    public function __construct($param)
    {
        parent::__construct();



        if (isset ($_POST["prenom"])) {
            $this->prenom = $_POST["prenom"];
        }


        if (isset ($_POST["promo"])) {
            $this->promo = $_POST["promo"];
        }
        if (isset ($_POST["description_"])) {
            $this->description_ = $_POST["description_"];
        }
        if (isset ($_POST["cheminImg"])) {
            $this->cheminImg = $_POST["cheminImg"];
        }
        if (isset ($_POST["password"])) {
            $this->password = $_POST["password"];
        }
        if (isset ($_POST["ID_utilisateur"])) {
            $this->ID_utilisateur = $_POST["ID_utilisateur"];
        }
        if (isset ($_POST["nom"])) {
            $this->nom = $_POST["nom"];
        }
        if (isset ($_POST["mail"])) {
            $this->mail = $_POST["mail"];
        }
        if (isset ($_POST["age"])) {
            $this->age = $_POST["age"];
        }
        if (isset ($_POST["type_utilisateur"])) {
            $this->type_utilisateur = $_POST["type_utilisateur"];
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
        $this->req = "UPDATE Utilisateur
        SET
        prenom = :prenom,
        nom = :nom,
        age = :age,
        Mot_de_passe = :mot_de_passe,
        mail = :mail,
        description_ = :description_,
        #chemin_img = :cheminImg,
        ID_promo = :ID_promo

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
        //$stmt->bindParam(':cheminImg', $this->cheminImg);
        $stmt->bindParam(':promo', $this->promo);

        //var_dump($this);
        
        //$this->prepaRequete($stmt);
        echo("toto");
        try {
        var_export($stmt->execute()); // execution de la requete.
        }
        catch (PDOException $e) {
        
        var_export($e->getMessage());   
        }
        echo("toto");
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







