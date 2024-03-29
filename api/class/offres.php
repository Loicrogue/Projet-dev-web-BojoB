<?php 

require_once("./class/BdBase.php");

class Offre extends BdBase {

// variable
    private $req;
    private $data;


// constructeur
    public function __construct($param)
    {
        parent::__construct();

        if(isset($param["nom"])) {
            $this->nom = $param["nom"];
        }
        //$this->param = $param;
    }

// méthode de requete
    public function Read() {

        $this->req = "SELECT * from offre_stage;";

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }

    
    public function create() {

        $this->req = '';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function update() {  // requete a ajuster dans votre cas
        $this->req = '';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function evaluate() {

        $this->req = '';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function delete() {

        $this->req = '';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }

    

    public function stat() { // cette requete a 3 version, voir requete sql

        $this->req = 'SELECT count(offre_stage.nom_stage), offre_stage.nom_stage, entreprise.nom_entreprise from offre_stage 
        join candidature on offre_stage.ID_stage = candidature.ID_stage
        join entreprise on offre_stage.ID_entreprise = entreprise.ID_entreprise
        group by offre_stage.nom_stage;';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        //echo json_encode($this->data, JSON_UNESCAPED_UNICODE);
        return $this->data;
    }

    

// méthode appelé par la méthode requete afin de fonctionner.
    public function prepaRequete($stmt) {

        //$pdo = getConnexion();
        //$stmt = $pdo->prepare($this->req); // on prepare la requete.

        $stmt->execute(); // execution de la requete.
        $this->data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
    }
}







