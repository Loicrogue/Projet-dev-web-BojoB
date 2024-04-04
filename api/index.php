<?php
header("Access-Control-Allow-Origin: *"); // ressource accessible par n'importe quelle origine.
header("Content-Type: application/json"); // corps de la réponse au format JSON
header("Access-Control-Allow-Methods: GET,HEAD,OPTIONS,POST,PUT");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");

$_POST = json_decode(file_get_contents("php://input"), true);

try {

    if (!empty($_GET['demande'])) {


        $url = explode("/", filter_var($_GET['demande'], FILTER_SANITIZE_URL));
        $parametreGet = []; // pour get


        foreach ($_GET as $key => $value) { // pour les parametres des requetes get
            if ($key != "demande") {
                $parametreGet[$key] = $value;
            }
        }

        switch ($url[0]) {

            case "connexion":
                require_once ("./class/session.php");
                $reqConnexion = new Authentication(); // parametre a verifier ca amrche
                $Connexion = $reqConnexion->connexion(); // mais pas la
                CheckConnexion($Connexion);
                exit(0);


            case "entreprises":
                require_once ("./controllerEntreprise.php");
                $reqEntreprise = new ControllerEntreprise($parametreGet, $url);
                $response = $reqEntreprise->controller();
                sendResponse($response);
                break;


            case "comptes":
                require_once ("./controllerCompte.php");
                $reqCompte = new ControllerCompte($parametreGet, $url);
                $response = $reqCompte->controller();
                sendResponse($response);
                break;


            case "offres": // a modif
                require_once ("./controllerOffre.php");
                $reqOffre = new ControllerOffre($parametreGet, $url);
                $response = $reqOffre->controller();
                sendResponse($response);
                break;

            case "favori":
                require_once ("./controllerFavori.php");
                var_dump($_POST);
                $reqFavori = new ControllerFavori($parametreGet, $url);
                $response = $reqFavori->controller();
                sendResponse($response);
                break;

            case "candidatures":
                require_once ("./controllerCandidature.php");
                // var_dump($_POST);
                $reqCandidature = new ControllerCandidature($parametreGet, $url);
                $response = $reqCandidature->controller();
                sendResponse($response);
                break;

            case "promos":
                require_once ("./controllerPromo.php");
                // var_dump($_POST);
                $reqPromo = new ControllerPromo($parametreGet, $url);
                $response = $reqPromo->controller();
                sendResponse($response);
                break;

            case "secteur":
                if (empty($url[1])) {

                    require_once ("./class/secteur.php");

                    $reqSecteur = new Secteur();
                    $response = $reqSecteur->Read();
                    sendResponse($response);

                } else {
                    throw new Exception("Vous n'avez pas renseigné le numéro de secteur");
                }
                break;

            case "ville":
                if (empty($url[1])) {

                    require_once ("./class/ville.php");

                    $reqVille = new Ville();
                    $response = $reqVille->Read();
                    sendResponse($response);

                } else {
                    throw new Exception("Vous n'avez pas renseigné le numéro de ville");
                }
                break;
            case "centre":
                if (empty($url[1])) {

                    require_once ("./class/centre.php");

                    $reqCentre = new Centre();
                    $response = $reqCentre->Read();
                    sendResponse($response);

                } else {
                    throw new Exception("Vous n'avez pas renseigné le numéro de centre");
                }
                break;
            case "promo":
                if (empty($url[1])) {

                    require_once ("./class/promo.php");

                    $reqPromo = new Promo();
                    $response = $reqPromo->Read();
                    sendResponse($response);

                } else {
                    throw new Exception("Vous n'avez pas renseigné le numéro de promo");
                }
                break;


            default:
                throw new Exception("La demande n'est pas valide, vérifiez l'url");



        }
    } else {
        throw new Exception("Problème de récupération de données.");
    }
} catch (Exception $e) {
    $erreur = [         // message d'erreur
        "message" => $e->getMessage(),
        "code" => $e->getCode()
    ];
}

function sendResponse($response)
{
    echo json_encode($response, JSON_UNESCAPED_UNICODE); // encode en prenant en compte les caractères unicode.
}

function CheckConnexion($Connexion)
{
    echo $Connexion ? "true" : "false";
}
