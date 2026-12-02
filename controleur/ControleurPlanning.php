<?php

require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../modele/Planning.php';

function gererPlanning(string $action): void
{
    // si aucun id n'est en session, le visiteur doit se connecter
    if (!isset($_SESSION['id_utilisateur'])) {
        header('Location: index.php?module=utilisateur&action=connexion');
        // header demande au navigateur de changer de page, exit arrete le code ici
        exit;
    }

    $modele = new Planning(getConnexion());
    // le compte vient de la session, y compris quand on demande la liste de courses
    $idUtilisateur = $_SESSION['id_utilisateur'];
    switch ($action) {
        case 'sauvegarder':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Allow: POST');
                http_response_code(405);
                exit('Utilisez le formulaire du planning.');
            }
            $jeton = $_POST['csrf'] ?? '';
            if (!is_string($jeton) || !hash_equals($_SESSION['csrf'], $jeton)) {
                http_response_code(403);
                exit('Requête invalide.');
            }
            try {
                $modele->sauvegarderEtGenererCourses($idUtilisateur);
            } catch (PDOException $exception) {
                http_response_code(500);
                exit('La sauvegarde a échoué. Revenez au planning pour réessayer.');
            }
            // en rechargeant la page des courses on relit la liste sans relancer la sauvegarde
            header('Location: index.php?module=planning&action=courses', true, 303);
            return;

        case 'courses':
            $courses = $modele->recupererCourses($idUtilisateur);
            require __DIR__ . '/../vue/courses.php';
            return;

        case 'index':
            break;

        default:
            http_response_code(404);
            exit('Action inconnue.');
    }

    $repas = $modele->recupererRepas($idUtilisateur);
    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

    // la vue peut utiliser $repas et $jours car elle est incluse ici
    require __DIR__ . '/../vue/planning.php';
}
