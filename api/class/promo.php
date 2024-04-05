<?php 

require_once("./class/BdBase.php");

class Promo extends BdBase {

// variable
    private $req;
    private $data;
    private $promo;


// constructeur
    public function __construct($param)
    {
        parent::__construct();


        foreach ($param as $key => $value) {
            // Assigner la valeur de $param à la propriété de l'objet
            $this->$key = $value;

        }
    }

// méthode de requete
    public function Read() {

        $this->req = "SELECT ID_promo, promo from promo
        where  IF (:promo <=> NULL, true, promo.ID_promo = :promo);";

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':promo', $this->promo);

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







