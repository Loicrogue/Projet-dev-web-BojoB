<?php

require_once ("./class/BdBase.php");

class Candidature extends BdBase
{

    private $data;
    private $req;
    private $nomPromo;
    private $ID_utilisateur;
    private $ID_stage;
    private $CV;
    private $etat;
    private $lettreMotivation;
    private $dateCandidature;

    public function __construct($param)
    {
        parent::__construct();
        
        foreach ($param as $key => $value) {
            $this->$key = $value;
        }

        $data = array(
            "ID_promo",
            "ID_utilisateur",
            "ID_stage",
            "CV", 
            "etat",
            "lettreMotivation",
            "date"
        );

        foreach ($data as $element) {
            if (isset ($_POST[$element])) {
                $this->{$element} = $_POST[$element];
            }
        }
    }


    public function read()
    {

        $this->req = "SELECT offre_stage.ID_stage, offre_stage.description_, offre_stage.nom_stage,
        entreprise.nom_entreprise
        from offre_stage
        inner join entreprise
        on offre_stage.ID_entreprise = entreprise.ID_entreprise
        
       ";

        $stmt = $this->conn->prepare($this->req);

        //var_dump($this->ID_stage);

       // $stmt->bindParam(':ID_stage', $this->ID_stage);

        $this->prepaRequete($stmt);
        return $this->data;
    }
    public function postuler()
    {

        $this->req = "INSERT INTO candidature (CV, lettre_motivation, date_candidature, etat, ID_stage, ID_utilisateur) 
        VALUES (:CV, :lettre_motivation, :date_candidature, 0, :ID_stage, :ID_utilisateur);";

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':CV', $this->CV);
        $stmt->bindParam(':lettre_motivation', $this->lettreMotivation);
        $stmt->bindParam(':date_candidature', $this->dateCandidature);
        $stmt->bindParam(':ID_stage', $this->ID_stage);
        $stmt->bindParam(':ID_utilisateur', $this->ID_utilisateur);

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

