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


        $this->req = "";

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

        $this->req = 'SELECT promo.promo, count(prend.ID_stage) 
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
            SUM(CASE WHEN TIMESTAMPDIFF(DAY, date_debut, date_fin) >= 90 THEN 1 ELSE 0 END) as plus_trois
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
    public function prepaRequete($stmt) {

        //$pdo = getConnexion();
        //$stmt = $pdo->prepare($this->req); // on prepare la requete.

        $stmt->execute(); // execution de la requete.
        $this->data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
    }
}







