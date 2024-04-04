<?php
class ControllerEntreprise
{
    private $parametreGet;
    private $url;
    private $reqEntreprise;


    public function __construct($param, $url)
    {
        $this->parametreGet = $param;
        $this->url = $url;
    }

    public function controller()
    {
        require_once ("./class/entreprise.php");
        $this->reqEntreprise = new Entreprise($this->parametreGet);

        switch ($this->url[1]) {
            case "read":
                $response = $this->reqEntreprise->Read();
                break;

            case "readOnly":
                $response = $this->reqEntreprise->selectEntreprise();
                break;

            case "create":
                $response = $this->reqEntreprise->create();
                break;

            case "update":
                $response = $this->reqEntreprise->update();
                break;

            case "evaluate":
                $response = $this->reqEntreprise->evaluate();
                break;

            case "delete":
                $response = $this->reqEntreprise->delete();
                break;

            case "stat":
                $response = $this->reqEntreprise->stat();
                break;

            case "statSecteur":
                $response = $this->reqEntreprise->statSecteur();
                break;

            case "statVille":
                $response = $this->reqEntreprise->statVille();
                break;

            case "statCandidature":
                $response = $this->reqEntreprise->statCandidature();
                break;

            case "bynote":
                $response = $this->reqEntreprise->triNote();
                break;

            case "bynotedesc":
                $response = $this->reqEntreprise->triNoteInv();
                break;

            default:
                throw new Exception("Erreur de requete.");
        }
        return $response;

    }
}
?>