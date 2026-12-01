<?php

require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../modele/Planning.php';

function afficherPlanning(): void
{
    if (!isset($_SESSION['id_utilisateur'])) {
        die('Connectez-vous pour consulter votre planning.');
    }

    $modele = new Planning(getConnexion());
    $repas = $modele->recupererRepas($_SESSION['id_utilisateur']);
    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

    require __DIR__ . '/../vue/planning.php';
}
