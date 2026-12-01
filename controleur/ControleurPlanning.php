<?php

require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../modele/Planning.php';

function afficherPlanning(): void
{
    // si aucun id n'est en session, le visiteur doit se connecter
    if (!isset($_SESSION['id_utilisateur'])) {
        header('Location: index.php?module=utilisateur&action=connexion');
        // header demande au navigateur de changer de page, exit arrete le code ici
        exit;
    }

    $modele = new Planning(getConnexion());
    // on prend l'id de la session pour charger le planning du bon compte
    $repas = $modele->recupererRepas($_SESSION['id_utilisateur']);
    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

    // la vue peut utiliser $repas et $jours car elle est incluse ici
    require __DIR__ . '/../vue/planning.php';
}
