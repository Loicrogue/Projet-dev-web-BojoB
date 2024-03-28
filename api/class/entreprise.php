<?php
session_start();
/* cree class bdd autre fichier */

require_once ("./class/BdBase.php");
/*
function getConnexion(){ // a ajuster par rapport au host
    return new PDO("mysql:host=129.151.245.210;dbname=bojob;charset=utf8","bojob","D3sZaxBKdAwEzLxZ");
}*/
/*
function sendJSON($infos){ // fonction d'envoi en JSON.
    header("Access-Control-Allow-Origin: *"); // ressource accessible par n'importe quelle origine.
    header("Content-Type: application/json"); // corps de la réponse au format JSON
    echo json_encode($infos,JSON_UNESCAPED_UNICODE); // encode en prenant en compte les caractères unicode.
}*/

class Entreprise extends BdBase
{

    // variable
    private $req;
    private $data;

    private $nom = null;// update + normal
    private $secteur = NULL;
    private $ville = null;
    private $offre = null;
    private $place_offre = null;
    private $salaire = null;
    private $etat = null;
    private $chemin_logo = null;
    private $chemin_baniere = null;
    private $ID_secteur = null;
    private $ID_ville = null;
    private $ID_entreprise = null;// update
    private $description = null;  // update
    private $CA = null;// update
    private $mail = null;// update
    private $site = null;// update
    private $collaborateurs = null;// update
    private $creation = null;// update
    private $note = null;// update

    // constructeur

    public function __construct($param)
    {
        parent::__construct();

        //var_dump($_POST);

        if (isset ($param["nom"])) {
            $this->nom = $param["nom"];
        }

        if (isset ($param["secteur"])) {
            $this->secteur = $param["secteur"];
        }

        if (isset ($param["ville"])) {
            $this->ville = $param["ville"];
        }

        if (isset ($param["offre"])) {
            $this->offre = $param["offre"];
        }

        if (isset ($param["place_offre"])) {
            $this->place_offre = $param["place_offre"];
        }

        if (isset ($param["salaire"])) {
            $this->salaire = $param["salaire"];
        }

        if (isset ($param["etat"])) {
            $this->etat = $param["etat"];
        }

        if (isset ($param["note"])) {
            $this->stat = $param["note"];
        }

        // pour le post

        if (isset ($_POST["ID_entreprise"])) {
            $this->ID_entreprise = $_POST["ID_entreprise"];
        }
        if (isset ($_POST["nom"])) {
            $this->nom = $_POST["nom"];
        }
        if (isset ($_POST["mail"])) {
            $this->mail = $_POST["mail"];
        }/*
    if(isset($_POST["adresse"])) {
        $this->adresse = $_POST["adresse"];
    }*/
        if (isset ($_POST["site"])) {
            $this->site = $_POST["site"];
        }/*
    if(isset($_POST["logo"])) {
        $this->logo = $_POST["logo"];
    }
    if(isset($_POST["banniere"])) {
        $this->banniere = $_POST["banniere"];
    }*/
        if (isset ($_POST["collaborateurs"])) {
            $this->collaborateurs = $_POST["collaborateurs"];
        }
        if (isset ($_POST["creation"])) {
            $this->creation = $_POST["creation"];
        }
        if (isset ($_POST["CA"])) {
            $this->CA = $_POST["CA"];
        }
        if (isset ($_POST["description"])) {
            $this->description = $_POST["description"];
        }
        if (isset ($_POST["ID_ville"])) {
            $this->ID_ville = $_POST["ID_ville"];
        }
        if (isset ($_POST["ID_secteur"])) {
            $this->ID_secteur = $_POST["ID_secteur"];
        }

        if (isset ($_POST["note"])) {
            $this->note = $_POST["note"];
        }

        //var_dump($this->description);
        /*
        $this->username = $_POST["login"];
        $this->password = $_POST["password"];
        $this->username = $_POST["login"];
        $this->password = $_POST["password"];
        $this->username = $_POST["login"];
        $this->password = $_POST["password"];
        $this->username = $_POST["login"];
        $this->password = $_POST["password"];
        $this->username = $_POST["login"];
        $this->password = $_POST["password"];
*/

    }

    // méthode de requete
    public function Read()
    {


        $this->req = "SELECT secteur.ID_secteur, ville.ID_ville, entreprise.ID_entreprise, AVG(evaluation.note) AS moyenne_note, COUNT(candidature.ID_candidature) AS nb_candidature, entreprise.chemin_logo, entreprise.chemin_banniere, YEAR(entreprise.date_creation) AS date_creation, entreprise.CA, entreprise.nb_collab, entreprise.mail, ville.adresse, entreprise.Web, entreprise.nom_entreprise, secteur.activite, ville.nom_ville, entreprise.description_ 
        FROM entreprise
        LEFT JOIN possede ON possede.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN evaluation ON evaluation.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN secteur ON possede.ID_secteur = secteur.ID_secteur
        LEFT JOIN localise ON localise.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN ville ON ville.ID_ville = localise.ID_ville
        LEFT JOIN offre_stage ON offre_stage.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN candidature ON candidature.ID_stage = offre_stage.ID_stage
        WHERE
        (:nom IS NULL OR entreprise.nom_entreprise = :nom) AND
        (:secteur IS NULL OR secteur.activite = :secteur) AND
        (:ville IS NULL OR ville.nom_ville = :ville) AND
        (:offre IS NULL OR offre_stage.nom_stage = :offre) AND
        (:place_offre IS NULL OR offre_stage.place_etudiant = :place_offre) AND
        (:salaire IS NULL OR offre_stage.salaire = :salaire) AND
        ('1' IS NULL OR entreprise.etat = '1')
        GROUP BY entreprise.nom_entreprise, offre_stage.nom_stage";

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':secteur', $this->secteur);
        $stmt->bindParam(':ville', $this->ville);
        $stmt->bindParam(':offre', $this->offre);
        $stmt->bindParam(':place_offre', $this->place_offre);
        $stmt->bindParam(':salaire', $this->salaire);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function create()
    {
        var_dump($_POST);

        $this->req = "INSERT INTO Entreprise VALUES
        (NULL ,:nom, :mail, :web, :nb_collab, :date_creation, :age_moyen, :CA, 1, :description_, :chemin_logo, :chemin_baniere);
        
        insert into possede values
        ((SELECT MAX(ID_entreprise) FROM Entreprise), :ID_secteur);
        
        insert into localise values
        ((SELECT MAX(ID_entreprise) FROM Entreprise), :ID_ville);

        insert into evaluation values
        (NULL, :note, (SELECT MAX(ID_entreprise) FROM Entreprise), (SELECT ID_utilisateur FROM utilisateur WHERE (utilisateur.login = :login_)));
        ";

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':mail', $this->secteur);
        $stmt->bindParam(':web', $this->ville);
        $stmt->bindParam(':nb_collab', $this->offre);
        $stmt->bindParam(':date_creation', $this->creation);
        $stmt->bindParam(':age_moyen', $this->salaire);
        $stmt->bindParam(':CA', $this->CA);
        // $stmt->bindParam(':etat', $this->etat);
        $stmt->bindParam(':description_', $this->description);
        $stmt->bindParam(':chemin_logo', $this->chemin_logo);
        $stmt->bindParam(':chemin_baniere', $this->chemin_baniere);
        $stmt->bindParam(':ID_secteur', $this->ID_secteur);
        $stmt->bindParam(':ID_ville', $this->ID_ville);
        $stmt->bindParam(':note', $this->note);
        $stmt->bindParam(':login_', $_SESSION['login']);
        // var_dump($this->note);


        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function update()
    {  // requete a ajuster dans votre cas
        //var_dump($_POST); // ca marche bien


        $this->req = 'UPDATE entreprise set 
    
        nom_entreprise = :nom,
        mail = :mail,
        web = :web,
        nb_collab = :nb_collab,
        date_creation = :date_creation,
        #age_moyen = :age_moyen,
        CA = :CA,
        #etat = :etat,
        description_ = :description_
        #chemin_logo = :chemin_logo,
        #chemin_banniere = :chemin_baniere,

        where ID_entreprise = :ID_entreprise;

        update localise set
        ID_ville = :ID_ville
        where
        ID_entreprise = :ID_entreprise;
        
        update possede set
        ID_secteur = :ID_secteur
        where
        ID_entreprise = :ID_entreprise;
        
        update evaluation set
        note = :note
        where
        ID_entreprise = :ID_entreprise;
        ';

        

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':nom', $this->nom, PDO::PARAM_STR);
        $stmt->bindParam(':mail', $this->mail, PDO::PARAM_STR);
        $stmt->bindParam(':web', $this->site, PDO::PARAM_STR);
        $stmt->bindParam(':nb_collab', $this->collaborateurs, PDO::PARAM_INT);
        $stmt->bindParam(':date_creation', $this->creation, PDO::PARAM_STR);
        $stmt->bindParam(':description_', $this->description, PDO::PARAM_STR);
        $stmt->bindParam(':ID_entreprise', $this->ID_entreprise, PDO::PARAM_INT);
        $stmt->bindParam(':CA', $this->CA, PDO::PARAM_INT);
        $stmt->bindParam(':ID_ville', $this->ID_ville, PDO::PARAM_INT);
        $stmt->bindParam(':ID_secteur', $this->ID_secteur, PDO::PARAM_INT);
        $stmt->bindParam(':age_moyen', $this->salaire);
        $stmt->bindParam(':etat', $this->etat);
        $stmt->bindParam(':chemin_logo', $this->etat);
        $stmt->bindParam(':chemin_baniere', $this->etat);
        $stmt->bindParam(':note', $this->note);
        /*
                var_dump($this->nom);
                var_dump($this->mail);
                var_dump($this->site);
                var_dump($this->collaborateurs);
                var_dump($this->creation);
                var_dump($this->description);
                var_dump($this->ID_entreprise);
                var_dump($this->CA);
        */


        $this->prepaRequete($stmt);
        return "ok";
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
        //var_dump("aaaaaa");
        $this->req = "UPDATE entreprise 
        SET etat = '0' 
        where ID_entreprise = :ID_entreprise;";

        $stmt = $this->conn->prepare($this->req);
        $stmt->bindParam(':ID_entreprise', $this->ID_entreprise);

        $this->prepaRequete($stmt);

        return $this->data;

    }

    public function stat()
    { // cette requete a 3 version, voir requete sql

        $this->req = "SELECT count(evaluation.note) as total, avg(evaluation.note) AS moyenne_note,
        entreprise.nom_entreprise, ville.nom_ville, entreprise.description_
        
        from entreprise
        
        left join possede on possede.ID_entreprise = entreprise.ID_entreprise
        left join secteur on possede.ID_secteur = secteur.ID_secteur
        left join evaluation on evaluation.ID_entreprise = entreprise.ID_entreprise
        left join localise on localise.ID_entreprise = entreprise.ID_entreprise
        left join ville on ville.ID_ville = localise.ID_ville
        
        group by entreprise.nom_entreprise
        order by moyenne_note desc, total desc";

        $stmt = $this->conn->prepare($this->req);


        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':secteur', $this->secteur);
        $stmt->bindParam(':ville', $this->ville);
        $stmt->bindParam(':offre', $this->offre);
        $stmt->bindParam(':place_offre', $this->place_offre);
        $stmt->bindParam(':salaire', $this->salaire);
        $stmt->bindParam(':etat', $this->etat);

        $this->prepaRequete($stmt);
        return $this->data;
    }

    public function triNote()
    { // cette requete a 3 version, voir requete sql

        $this->req = "SELECT entreprise.ID_entreprise, count(evaluation.note) as total, AVG(evaluation.note) AS moyenne_note, COUNT(candidature.ID_candidature) AS nb_candidature, entreprise.chemin_logo, entreprise.chemin_banniere, YEAR(entreprise.date_creation) AS date_creation, entreprise.CA, entreprise.nb_collab, entreprise.mail, ville.adresse, entreprise.Web, entreprise.nom_entreprise, secteur.activite, ville.nom_ville, entreprise.description_ 
        FROM entreprise
        LEFT JOIN possede ON possede.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN evaluation ON evaluation.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN secteur ON possede.ID_secteur = secteur.ID_secteur
        LEFT JOIN localise ON localise.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN ville ON ville.ID_ville = localise.ID_ville
        LEFT JOIN offre_stage ON offre_stage.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN candidature ON candidature.ID_stage = offre_stage.ID_stage
        WHERE
        (:nom IS NULL OR entreprise.nom_entreprise = :nom) AND
        (:secteur IS NULL OR secteur.activite = :secteur) AND
        (:ville IS NULL OR ville.nom_ville = :ville) AND
        (:offre IS NULL OR offre_stage.nom_stage = :offre) AND
        (:place_offre IS NULL OR offre_stage.place_etudiant = :place_offre) AND
        (:salaire IS NULL OR offre_stage.salaire = :salaire) AND
        ('1' IS NULL OR entreprise.etat = '1')
        GROUP BY entreprise.nom_entreprise, offre_stage.nom_stage
        order by moyenne_note desc, total desc";

        $stmt = $this->conn->prepare($this->req);


        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':secteur', $this->secteur);
        $stmt->bindParam(':ville', $this->ville);
        $stmt->bindParam(':offre', $this->offre);
        $stmt->bindParam(':place_offre', $this->place_offre);
        $stmt->bindParam(':salaire', $this->salaire);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function triNoteInv()
    { // cette requete a 3 version, voir requete sql

        $this->req = "SELECT entreprise.ID_entreprise, count(evaluation.note) as total, AVG(evaluation.note) AS moyenne_note, COUNT(candidature.ID_candidature) AS nb_candidature, entreprise.chemin_logo, entreprise.chemin_banniere, YEAR(entreprise.date_creation) AS date_creation, entreprise.CA, entreprise.nb_collab, entreprise.mail, ville.adresse, entreprise.Web, entreprise.nom_entreprise, secteur.activite, ville.nom_ville, entreprise.description_ 
        FROM entreprise
        LEFT JOIN possede ON possede.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN evaluation ON evaluation.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN secteur ON possede.ID_secteur = secteur.ID_secteur
        LEFT JOIN localise ON localise.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN ville ON ville.ID_ville = localise.ID_ville
        LEFT JOIN offre_stage ON offre_stage.ID_entreprise = entreprise.ID_entreprise
        LEFT JOIN candidature ON candidature.ID_stage = offre_stage.ID_stage
        WHERE
        (:nom IS NULL OR entreprise.nom_entreprise = :nom) AND
        (:secteur IS NULL OR secteur.activite = :secteur) AND
        (:ville IS NULL OR ville.nom_ville = :ville) AND
        (:offre IS NULL OR offre_stage.nom_stage = :offre) AND
        (:place_offre IS NULL OR offre_stage.place_etudiant = :place_offre) AND
        (:salaire IS NULL OR offre_stage.salaire = :salaire) AND
        ('1' IS NULL OR entreprise.etat = '1')
        GROUP BY entreprise.nom_entreprise, offre_stage.nom_stage
        order by moyenne_note asc, total asc";

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':secteur', $this->secteur);
        $stmt->bindParam(':ville', $this->ville);
        $stmt->bindParam(':offre', $this->offre);
        $stmt->bindParam(':place_offre', $this->place_offre);
        $stmt->bindParam(':salaire', $this->salaire);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    // méthode appelé par la méthode requete afin de fonctionner.
    public function prepaRequete($stmt)
    {

        try {
            $stmt->execute(); // execution de la requete.
        } catch (Exception $e) {
            var_dump($e);
        }
        $this->data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
    }
}





