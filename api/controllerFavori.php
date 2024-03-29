<?php
class ControllerFavori
{
    private $parametreGet;
    private $url;
    private $reqFavori; 


    public function __construct($param, $url)
    {
        $this->parametreGet = $param;
        $this->url = $url;
    }

    public function controller()
    {
        require_once ("./class/favori.php");
        $this->reqFavori = new Favori($this->parametreGet);

        switch ($this->url[1]) {
            case "read":
                require_once ("./class/favori.php");
                $response = $this->reqFavori->Read();
                break;

            default:
                throw new Exception("Erreur de requete.");
        }
        return $response;
    }
}
?>