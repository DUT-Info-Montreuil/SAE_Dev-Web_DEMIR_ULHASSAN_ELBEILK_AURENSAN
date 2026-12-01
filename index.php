<?php

require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/controleur/RecetteControleur.php';

$pdo = getConnexion();
$controleur = new RecetteControleur($pdo);
$controleur->consulterRecettes();