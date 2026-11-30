<?php
session_start();
require_once __DIR__ . "/config/connexion.php";
require_once __DIR__ . "/modele/Utilisateur.php";
require_once __DIR__ . "/controleur/ControleurUtilisateur.php";

if (!isset($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$pdo = getConnexion();
$modele = new Utilisateur($pdo);
$controleur = new ControleurUtilisateur($modele);
$module = $_GET["module"] ?? "accueil";
$action = $_GET["action"] ?? "index";

switch ($module) {
    case "accueil":
        require __DIR__ . "/vue/accueil.php";
        break;

    case "utilisateur":

        switch ($action) {

            case "inscription":
                $controleur->inscription();
                break;

            case "connexion":
                $controleur->connexion();
                break;

            case "deconnexion":
                $controleur->deconnexion();
                break;

            default:
                http_response_code(404);
                echo "Action inconnue.";
                break;
        }

        break;

    default:
        http_response_code(404);
        echo "Page introuvable.";
        break;
}