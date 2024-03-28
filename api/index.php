<?php
header("Access-Control-Allow-Origin: *"); // ressource accessible par n'importe quelle origine.
header("Content-Type: application/json"); // corps de la réponse au format JSON
header("Access-Control-Allow-Methods: GET,HEAD,OPTIONS,POST,PUT");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");

$_POST = json_decode(file_get_contents("php://input"), true);

try {

    if (!empty ($_GET['demande'])) {

        //$_POST = json_decode(file_get_contents("php://input"), true);

        $url = explode("/", filter_var($_GET['demande'], FILTER_SANITIZE_URL));

        $parametreGet = []; // pour get
        //$parametrePost = []; // pour post

        foreach ($_GET as $key => $value) { // pour les parametres des requetes get
            if ($key != "demande") {
                $parametreGet[$key] = $value;
            }
        }

        //echo json_encode($_POST, JSON_UNESCAPED_UNICODE);


        /*
        foreach($_POST as $key => $value) { // pour les parametres des requetes post
            if ($key != "demande") {
                $parametrePost[$key] = $value;
            }
        }*/




        switch ($url[0]) {  // cas par rapport au lien

            case "connexion": //connexion bdd

                require_once ("./class/session.php");

                $reqConnexion = new Authentication(); // parametre a verifier ca amrche

                $Connexion = $reqConnexion->connexion(); // mais pas la

                CheckConnexion($Connexion);


                exit (0);

            case "entreprises": // recherche entreprise

                require_once ("./class/entreprise.php");
                switch ($url[1]) {
                    case "read":
                        $reqEntreprise = new Entreprise($parametreGet);
                        $response = $reqEntreprise->Read();
                        sendResponse($response);
                        break;

                    case "create":
                        $reqEntreprise = new Entreprise($parametreGet);
                        $response = $reqEntreprise->create();
                        break;

                    case "update":
                        //var_dump($_POST);
                        $reqEntreprise = new Entreprise($parametreGet);
                        $response = $reqEntreprise->update();
                        
                        sendResponse($response);
                        break;

                    case "evaluate":
                        $reqEntreprise = new Entreprise($parametre);
                        $response = $reqEntreprise->evaluate();
                        break;

                    case "delete":
                        $reqEntreprise = new Entreprise($parametreGet);
                        $response = $reqEntreprise->delete();
                        break;

                    case "stat":
                        $reqStat = new Entreprise($parametreGet);
                        $response = $reqStat->stat();
                        //echo json_encode($response, JSON_UNESCAPED_UNICODE);
                        sendResponse($response);
                        break;
                    
                    case "byNote":
                        $reqStat = new Entreprise($parametreGet);
                        $response = $reqStat->triNote();
                        //echo json_encode($response, JSON_UNESCAPED_UNICODE);
                        sendResponse($response);
                        break;

                    case "byNoteDesc":
                        $reqStat = new Entreprise($parametreGet);
                        $response = $reqStat->triNoteInv();
                        //echo json_encode($response, JSON_UNESCAPED_UNICODE);
                        sendResponse($response);
                        break;

                    default:
                        throw new Exception("Erreur de requete.");
                }
                break;


            case "offres": // recherche offre
                if ($url[0]) {

                    require_once ("./class/offres.php");
                    switch ($url[1]) {
                        case "read":
                            $reqOffre = new Offre($parametre);
                            $response = $reqOffre->Read();
                            break;

                        case "create":
                            $reqOffre = new Offre($parametre);
                            $response = $reqOffre->create();
                            break;

                        case "update":
                            $reqOffre = new Offre($parametre);
                            $response = $reqOffre->update();
                            break;

                        case "evaluate":
                            $reqOffre = new Offre($parametre);
                            $response = $reqOffre->evaluate();
                            break;

                        case "delete":
                            $reqOffre = new Offre($parametre);
                            $response = $reqOffre->delete();
                            break;

                        case "stat":
                            $reqOffre = new Offre($parametreGet);
                            $response = $reqOffre->stat();
                            sendResponse($response);
                            break;

                        default:
                            throw new Exception("Erreur de requete.");
                    }

                } else {
                    throw new Exception("Vous n'avez pas renseigné le numéro d offre");
                }
                break;

            
            case "pilotes": // recherche pilote
                require_once ("./class/pilotes.php");
                switch ($url[1]) {
                        case "read":
                            $reqPilote = new Compte($parametreGet);
                            $response = $reqPilote->Read();
                            sendResponse($response);
                            break;

                        case "updateEtudiant":
                            
                            $reqPilote = new Compte($parametreGet);
                            $response = $reqPilote->updateEtudiant();
                            sendResponse($response);
                            break;

                        case "updatePilote":
                            $reqPilote = new Compte($parametreGet);
                            $response = $reqPilote->updatePilote();
                            sendResponse($response);
                            break;

                        default:
                        throw new Exception("Erreur de requete.");
                    }
                    break;

                    /*

            case "etudiants": // recherche etudiant
                if (empty ($url[1])) {

                    require_once ("./class/etudiants.php");

                } else {
                    throw new Exception("Vous n'avez pas renseigné le numéro de formation");
                }
                break;*/





            case "secteur":
                if (empty ($url[1])) {

                    require_once ("./class/secteur.php");

                    $reqSecteur = new Secteur();
                    $response = $reqSecteur->Read();
                    sendResponse($response);

                } else {
                    throw new Exception("Vous n'avez pas renseigné le numéro de secteur");
                }
                break;

            case "favori":
                switch ($url[1]) {
                    case "read":
                    require_once ("./class/favori.php");

                    $reqFavori = new Favori();
                    $response = $reqFavori->Read();
                    sendResponse($response);
                    break;
                default:
                throw new Exception("Erreur de requete.");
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
    //var_dump( $Connexion );
    echo $Connexion ? "true" : "false";
}
