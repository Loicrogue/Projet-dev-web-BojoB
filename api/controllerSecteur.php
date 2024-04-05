<?php
class ControllerSecteur
{
    private $parametreGet;
    private $url;
    private $reqSecteur; 


    public function __construct($param, $url)
    {
        $this->parametreGet = $param;
        $this->url = $url;
    }

    public function controller()
    {
        require_once ("./class/secteur.php");
        $this->reqSecteur = new Secteur($this->parametreGet);

        switch ($this->url[1]) {
            case "read":
                $response = $this->reqSecteur->Read();
                break;


            default:
                throw new Exception("Erreur de requete.");
        }
        return $response;
    }
}
?>