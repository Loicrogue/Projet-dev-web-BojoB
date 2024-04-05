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
    private $login;
    private $ville;


    // constructeur
    public function __construct($param)
    {

        foreach ($param as $key => $value) {
            // Assigner la valeur de $param à la propriété de l'objet
            $this->$key = $value;
        }

        parent::__construct();
        ;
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
            "type_utilisateur",
            "login"
        );

        foreach ($data as $element) {
            if (isset($_POST[$element])) {
                $this->{$element} = $_POST[$element];
            }
        }

    }



    // méthode de requete
    public function Read()
    {
        if ($this->type_utilisateur == 0) {
            $this->req = "SELECT utilisateur.prenom, utilisateur.nom, utilisateur.type_utilisateur, utilisateur.mail, 
            utilisateur.description_, promo.ID_promo , ville.nom_ville, utilisateur.ID_utilisateur, utilisateur.age,/*candidature.ID_candidature,*/
            utilisateur.chemin_img from utilisateur
            left join promo on promo.ID_promo = utilisateur.ID_promo
            left join situe on promo.ID_promo = situe.ID_promo
            left join ville on situe.ID_ville = ville.ID_ville
            /*left join candidature on candidature.ID_utilisateur = utilisateur.ID_utilisateur*/
            where
            (IF (:nom <=> NULL, true, utilisateur.nom LIKE CONCAT('%',:nom,'%')) or 
            IF (:nom <=> NULL, true, utilisateur.prenom LIKE CONCAT('%',:nom,'%'))) and
            IF (:ville <=> NULL, true, ville.nom_ville = :ville) and
            IF (:promo <=> NULL, true, promo.ID_promo = :promo) and
            IF (:type_utilisateur <=> NULL, true, utilisateur.type_utilisateur = :type_utilisateur) and
            utilisateur.type_utilisateur != 2
            ORDER BY utilisateur.ID_utilisateur;
            ";
        } else if ($this->type_utilisateur == 1) {
            $this->req = "SELECT utilisateur.prenom, utilisateur.nom, utilisateur.type_utilisateur, utilisateur.mail, 
            utilisateur.description_, promo.ID_promo , ville.nom_ville, utilisateur.ID_utilisateur, utilisateur.age,
            utilisateur.chemin_img from utilisateur
            left join gere on gere.ID_utilisateur = utilisateur.ID_utilisateur
            left join promo on promo.ID_promo = gere.ID_promo
            left join situe on promo.ID_promo = situe.ID_promo
            left join ville on situe.ID_ville = ville.ID_ville
            /*left join candidature on candidature.ID_utilisateur = utilisateur.ID_utilisateur*/
            where
            (IF (:nom <=> NULL, true, utilisateur.nom LIKE CONCAT('%',:nom,'%')) or 
            IF (:nom <=> NULL, true, utilisateur.prenom LIKE CONCAT('%',:nom,'%'))) and
            IF (:ville <=> NULL, true, ville.nom_ville = :ville) and
            IF (:promo <=> NULL, true, promo.ID_promo = :promo) and
            IF (:type_utilisateur <=> NULL, true, utilisateur.type_utilisateur = :type_utilisateur) and
            utilisateur.type_utilisateur != 2
            ORDER BY utilisateur.ID_utilisateur;
            ";
        }

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindValue(':nom', $this->nom);
        //$stmt->bindValue(':prenom', $this->prenom);
        $stmt->bindValue(':ville', $this->ville);
        $stmt->bindValue(':promo', $this->ID_promo);
        $stmt->bindValue(':type_utilisateur', $this->type_utilisateur);

        $this->prepaRequete($stmt);
        return $this->data;
    }

    public function getTypes()
    {

        $this->req = "SELECT utilisateur.type_utilisateur 
        from utilisateur
        group by utilisateur.type_utilisateur
        ";

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function createEtudiant()
    {

        $this->req = "INSERT INTO Utilisateur 
        (login_, Mot_de_passe, age, prenom, nom, mail, description_, chemin_img, type_utilisateur, ID_promo) 
        VALUES 
        (:login_, :mot_de_passe, :age, :prenom, :nom, :mail, :description_, :chemin_img, :type_utilisateur, :ID_promo);";

        $stmt = $this->conn->prepare($this->req);

        $this->type_utilisateur = intval($this->type_utilisateur);
        $this->age = intval($this->age);
        $this->ID_promo = intval($this->ID_promo);


        $stmt->bindValue(':login_', $this->login);
        $stmt->bindValue(':mot_de_passe', $this->password);
        $stmt->bindValue(':age', $this->age);
        $stmt->bindValue(':prenom', $this->prenom);
        $stmt->bindValue(':nom', $this->nom);
        $stmt->bindValue(':mail', $this->mail);
        $stmt->bindValue(':description_', $this->description_);
        $stmt->bindValue(':chemin_img', $this->cheminImg);
        $stmt->bindValue(':type_utilisateur', $this->type_utilisateur);
        $stmt->bindValue(':ID_promo', $this->ID_promo);

        $this->prepaRequete($stmt);
        return $this->data;
    }

    public function createPilote()
    {

        $this->req = "INSERT INTO Utilisateur (
            ID_utilisateur,
            login,
            Mot_de_passe,
            prenom,
            nom,
            mail,
            description_,
            chemin_img,
            type_utilisateur,
            ID_promo
        ) 
        VALUES 
        (6, 'jAABBAane_smith', 'securAAABBepass456', 'JaAAABBne', 'SmAAAiBBth', 'jane.smiBBtaaah@mail.com', 'Expert eBBn AAAanalyse financière.', 'jane_imAABBg.png', 1, null);
        
        insert into gere (ID_utilisateur, ID_promo)
        values (6, 2);";

        $stmt = $this->conn->prepare($this->req);

        $this->prepaRequete($stmt);
        return $this->data;
    }


    public function updateEtudiant()
    {
        var_dump("nom :", $this->nom);
        var_dump("ID :", $this->ID_utilisateur);
        var_dump("type :", $this->type_utilisateur);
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

        $stmt->bindParam(':type_utilisateur', $this->type_utilisateur, PDO::PARAM_INT);
        $stmt->bindParam(':ID_utilisateur', $this->ID_utilisateur, PDO::PARAM_INT);
        $stmt->bindParam(':nom', $this->nom, PDO::PARAM_STR);
        $stmt->bindParam(':prenom', $this->prenom, PDO::PARAM_STR);
        $stmt->bindParam(':age', $this->age, PDO::PARAM_INT);
        $stmt->bindParam(':mot_de_passe', $this->password, PDO::PARAM_STR);
        $stmt->bindParam(':mail', $this->mail, PDO::PARAM_STR);
        $stmt->bindParam(':description_', $this->description_, PDO::PARAM_STR);
        $stmt->bindParam(':cheminImg', $this->cheminImg, PDO::PARAM_STR);
        $stmt->bindParam(':ID_promo', $this->ID_promo, PDO::PARAM_INT);

        $this->prepaRequete($stmt);
        return $this->data;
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

        $this->req = 'DELETE from utilisateur
        where ID_utilisateur = :ID_utilisateur;';

        $stmt = $this->conn->prepare($this->req);

        $stmt->bindValue(':ID_utilisateur', $this->ID_utilisateur);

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







