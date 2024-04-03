<?php

require_once ("./class/BdBase.php");

class Offre extends BdBase
{

    // variable
    private $req;
    private $data;
    private $competence = NULL;
    private $ville = NULL;
    private $promo = NULL;
    private $date_debut = NULL;


    // constructeur
    public function __construct($param)
    {
        parent::__construct();

        foreach ($param as $key => $value) {
            // Assigner la valeur de $param à la propriété de l'objet
            $this->$key = $value;
        }

        $data = array(
            "competence",
            "ville",
            "promo",
            "date_debut",
            // a add qd j en aurais besoin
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
        $this->req = "SELECT offre_stage.ID_stage, entreprise.mail, entreprise.Web, offre_stage.nom_stage, competence.competence, entreprise.Web, 
        ville.nom_ville, ville.adresse, entreprise.nom_entreprise, promo.promo, offre_stage.description_,
        offre_stage.salaire, offre_stage.date_debut, offre_stage.place_etudiant, offre_stage.nom_stage,
        offre_stage.date_debut, offre_stage.date_fin, count(candidature.ID_candidature) as candidature
        from offre_stage
        LEFT join demande on demande.ID_stage = offre_stage.ID_stage
        LEFT join competence on competence.ID_competence = demande.ID_competence
        LEFT join entreprise on entreprise.ID_entreprise = offre_stage.ID_entreprise
        LEFT join lieu on lieu.ID_stage = offre_stage.ID_stage
        LEFT join ville on ville.ID_ville = lieu.ID_ville
        LEFT join prend on prend.ID_stage = offre_stage.ID_stage
        LEFT join promo on promo.ID_promo = prend.ID_promo
        LEFT join candidature on candidature.ID_candidature = offre_stage.ID_stage
        
        where

        IF (:competence <=> NULL, true, competence.competence = :competence) and
        IF (:ville <=> NULL, true, ville.nom_ville = :ville) and
        IF (:promo <=> NULL, true, promo.ID_promo = :promo) and
        IF (:date_debut <=> NULL, true, offre_stage.date_debut = :date_debut)
        
        
        group by offre_stage.ID_stage;";

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':competence', $this->competence);
        $stmt->bindParam(':ville', $this->ville);
        $stmt->bindParam(':promo', $this->promo);
        $stmt->bindParam(':date_debut', $this->date_debut);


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


    public function update()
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
    public function prepaRequete($stmt)
    {

        //$pdo = getConnexion();
        //$stmt = $pdo->prepare($this->req); // on prepare la requete.

        $stmt->execute(); // execution de la requete.
        $this->data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
    }
}







