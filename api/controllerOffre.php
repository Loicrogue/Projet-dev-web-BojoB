<?php
class ControllerOffre
{
    private $parametreGet;
    private $url;
    private $reqOffre; 


    public function __construct($param, $url)
    {
        $this->parametreGet = $param;
        $this->url = $url;
    }

    public function controller()
    {
        require_once ("./class/offres.php");
        $this->reqOffre = new Offre($this->parametreGet);

        switch ($this->url[1]) {
            case "read":
                $response = $this->reqOffre->Read();
                break;

            case "create":
                $response = $this->reqOffre->create();
                break;

            case "postuler":
                $response = $this->reqOffre->postuler();
                break;

            case "update":
                $response = $this->reqOffre->update();
                break;

            case "evaluate":
                $response = $this->reqOffre->evaluate();
                break;

            case "delete":
                $response = $this->reqOffre->delete();
                break;

            case "stat":
                $response = $this->reqOffre->stat();
                break;
            

            default:
                throw new Exception("Erreur de requete.");
        }
        return $response;
    }
}
?>