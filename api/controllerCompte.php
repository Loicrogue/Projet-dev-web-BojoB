<?php
class ControllerCompte
{
    private $parametreGet;
    private $url;
    private $reqPilote;


    public function __construct($param, $url)
    {
        $this->parametreGet = $param;
        $this->url = $url;
    }

    public function controller()
    {
        require_once ("./class/comptes.php");
        $this->reqPilote = new Compte($this->parametreGet);

        switch ($this->url[1]) {
            case "read":
                $response = $this->reqPilote->Read();
                break;

            case "createEtudiant":
                $response = $this->reqPilote->createEtudiant();
                break;


            case "createPilote":
                $response = $this->reqPilote->createPilote();
                break;


            case "updateEtudiant":
                $response = $this->reqPilote->updateEtudiant();
                break;

            case "updatePilote":
                $response = $this->reqPilote->updatePilote();
                break;

            case "delete":
                $response = $this->reqPilote->delete();
                break;

            case "getTypes":
                $response = $this->reqPilote->getTypes();
                break;

            default:
                throw new Exception("Erreur de requete.");
        }
        return $response;

    }
}
?>