<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/controleur/RecetteControleur.php';

$pdo = getConnexion();
$controleur = new RecetteControleur(new RecetteModele($pdo), new RecetteRepository(), new RecetteVue());

$route = isset($_GET["route"]) ? $_GET["route"] : "liste";

if ($route === "detail") {
    $id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
    $controleur->detail($id);
} else {
    $controleur->consulterRecettes();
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


session_start();

$module = $_GET['module'] ?? 'accueil';

if ($module === 'planning') {
    require __DIR__ . '/controleur/ControleurPlanning.php';
    afficherPlanning();
} elseif ($module === 'accueil') {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>MealPlan</title>
    </head>
    <body>
        <h1>MealPlan</h1>
        <a href="index.php?module=planning">Consulter mon planning</a>
    </body>
    </html>
    <?php
} else {
    die('Page introuvable.');
}

