<?php
class ControllerCandidature
{
    private $parametreGet;
    private $url;
    private $reqCandidature;


    public function __construct($param, $url)
    {
        $this->parametreGet = $param;
        $this->url = $url;
    }

    public function controller()
    {
        require_once ("./class/candidature.php");
        $this->reqCandidature = new Candidature($this->parametreGet);

        switch ($this->url[1]) {

            case "read":
                $response = $this->reqCandidature->read();
            break;

            case "postuler":
                $response = $this->reqCandidature->postuler();
            break;


            default:
                throw new Exception("Erreur de requete.");
        }
        return $response;

    }
}
?>