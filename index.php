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
}