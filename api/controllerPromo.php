<?php
class ControllerPromo
{
    private $parametreGet;
    private $url;
    private $reqPromo; 


    public function __construct($param, $url)
    {
        $this->parametreGet = $param;
        $this->url = $url;
    }

    public function controller()
    {
        require_once ("./class/promo.php");
        $this->reqPromo = new Promo($this->parametreGet);

        switch ($this->url[1]) {
            case "read":
                $response = $this->reqPromo->Read();
                break;


            default:
                throw new Exception("Erreur de requete.");
        }
        return $response;
    }
}
?>