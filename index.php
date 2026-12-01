<?php
require_once __DIR__ . '/controleur/RecetteControleur.php';

$controleur = new RecetteControleur(new RecetteRepository(), new RecetteVue());

$route = isset($_GET["route"]) ? $_GET["route"] : "";

if ($route === "detail") {
    $id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
    $controleur->detail($id);
} else {
    echo "Page inconnue";
}