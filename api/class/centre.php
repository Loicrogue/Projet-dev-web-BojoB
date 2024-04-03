<?php 

require_once("./class/BdBase.php");

class Centre extends BdBase {

// variable
    private $req;
    private $data;


// constructeur
    public function __construct()
    {
        parent::__construct();
    }

// méthode de requete
    public function Read() {

        $this->req = "SELECT * 
        from ville
        left join situe on situe.ID_ville = ville.ID_ville
        left join promo on promo.ID_promo = situe.ID_promo
        where
        promo.ID_promo IS NOT NULL
        ";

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







