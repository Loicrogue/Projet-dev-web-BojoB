<?php

require_once ("./class/BdBase.php");

class Offre extends BdBase
{

    // variable
    private $req;
    private $data;
    private $competence = NULL;
    private $date_debut = NULL;
    private $ville = NULL;
    private $promo = NULL;
    private $nom_stage = NULL;
    private $salaire = NULL;
    private $ID_stage = NULL;
    private $ID_promo = NULL;
    private $ID_entreprise = NULL;
    private $description_ = NULL;
    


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
            "description_",
            "ID_entreprise",
            "ID_promo",
            "ID_stage",
            "salaire",
            "nom_stage"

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
        $this->req = "INSERT INTO Offre_Stage (
            nom_stage, salaire, description_, ID_entreprise
        ) VALUES (
           :nom_stage, :salaire, :description_, :ID_entreprise
        );";

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':nom_stage', $this->nom_stage);
        $stmt->bindParam(':salaire', $this->salaire);
        $stmt->bindParam(':description_', $this->description_);
        $stmt->bindParam(':ID_entreprise', $this->ID_entreprise);
    
        $this->prepaRequete($stmt);

        $this->update1();
        return $this->data;
    }


    public function create1()
    {

        $this->req = "INSERT INTO prend VALUES
        ((SELECT max(offre_stage.ID_stage) from offre_stage), :ID_promo);";

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':ID_promo', $this->ID_promo);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function update()
    {
        $this->req = "UPDATE Offre_Stage
                      SET nom_stage = :nom_stage,
                          salaire = :salaire,
                          description_ = :description_
                      WHERE ID_stage = :ID_stage;";
        
        $stmt = $this->conn->prepare($this->req);
        
        $stmt->bindParam(':nom_stage', $this->nom_stage);
        $stmt->bindParam(':salaire', $this->salaire);
        $stmt->bindParam(':description_', $this->description_);
        $stmt->bindParam(':ID_stage', $this->ID_stage);
    
        $this->prepaRequete($stmt);

        $this->update1();

        return $this->data;
    }


    public function update1()
    {
        $this->req = "UPDATE prend
                      SET ID_promo = :ID_promo
                      WHERE ID_stage = :ID_stage;";
        
        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':ID_stage', $this->ID_stage);
        $stmt->bindParam(':ID_promo', $this->ID_promo);
    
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

    public function statCompetence() { 

        $this->req = 'SELECT c.competence, count(d.ID_competence) 
        FROM demande d
        JOIN competence c ON c.ID_competence = d.ID_competence
        GROUP BY d.ID_stage
        ';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }

    public function statLocality() { 

        $this->req = 'SELECT v.nom_ville, count(l.ID_stage) 
        FROM lieu l
        JOIN ville v ON v.ID_ville = l.ID_ville
        GROUP BY l.ID_ville
        ';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }

    public function statPromotion() { 

        $this->req = 'SELECT promo.promo AS promotion, count(prend.ID_stage) 
        FROM prend
        JOIN promo ON promo.ID_promo = prend.ID_promo
        GROUP BY prend.ID_promo
        ';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }

    public function statDuration() { 

        $this->req = 'SELECT
            SUM(CASE WHEN TIMESTAMPDIFF(DAY, date_debut, date_fin) < 30 THEN 1 ELSE 0 END) as moins_un,
            SUM(CASE WHEN TIMESTAMPDIFF(DAY, date_debut, date_fin) >= 30 AND TIMESTAMPDIFF(DAY, date_debut, date_fin) < 60 THEN 1 ELSE 0 END) as un_a_deux,
            SUM(CASE WHEN TIMESTAMPDIFF(DAY, date_debut, date_fin) >= 60 AND TIMESTAMPDIFF(DAY, date_debut, date_fin) < 90 THEN 1 ELSE 0 END) as deux_a_trois,
            SUM(CASE WHEN TIMESTAMPDIFF(DAY, date_debut, date_fin) >= 90 AND TIMESTAMPDIFF(DAY, date_debut, date_fin) < 120 THEN 1 ELSE 0 END) as trois_a_quatre,
            SUM(CASE WHEN TIMESTAMPDIFF(DAY, date_debut, date_fin) >= 120 THEN 1 ELSE 0 END) as plus_quatre
            FROM offre_stage
        ';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }



    public function statWishJob() { 

        $this->req = 'SELECT o.nom_stage, count(f.ID_favori) as nb
        FROM favori f
        JOIN offre_stage o ON f.ID_stage = o.ID_stage
        GROUP BY f.ID_stage
        ORDER BY nb DESC
        LIMIT 3
        ';

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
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







