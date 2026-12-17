<?php

require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../modele/Planning.php';
require_once __DIR__ . '/../modele/RecetteRepository.php';

function verifierJetonPlanning(): void
{
    $jeton = $_POST['csrf'] ?? '';
    if (!is_string($jeton) || !hash_equals($_SESSION['csrf'], $jeton)) {
        http_response_code(403);
        exit('Requête invalide.');
    }
}

function gererPlanning(string $action): void
{
    // si aucun id n'est en session, le visiteur doit se connecter
    if (!isset($_SESSION['id_utilisateur'])) {
        header('Location: index.php?module=utilisateur&action=connexion');
        // header demande au navigateur de changer de page, exit arrete le code ici
        exit;
    }

    $pdo = getConnexion();
    $modele = new Planning($pdo);
    // le compte vient de la session, y compris quand on demande la liste de courses
    $idUtilisateur = $_SESSION['id_utilisateur'];
    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
    // on recupere la semaine choisie
    $semaine = filter_input(INPUT_GET, 'semaine', FILTER_VALIDATE_INT);

    if ($semaine === null || $semaine === false || $semaine < -520 || $semaine > 520) {
        $semaine = 0;
    }

    // on calcule le debut et la fin de la semaine choisie
    $lundiActuel = strtotime('monday this week');
    $debutSemaine = date('Y-m-d', strtotime(($semaine * 7) . ' days', $lundiActuel));
    $finSemaine = date('Y-m-d', strtotime('+6 days', strtotime($debutSemaine)));

    switch ($action) {
        case 'ajouter':
            $idRecette = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
            if (!$idRecette) {
                http_response_code(400);
                exit('Identifiant de recette invalide.');
            }
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $repository = new RecetteRepository($pdo);
                $recette = $repository->findById($idRecette);
                if ($recette === null) {
                    http_response_code(404);
                    exit('Recette introuvable.');
                }
                require __DIR__ . '/../vue/ajout_repas.php';
                return;
            }
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Allow: GET, POST');
                http_response_code(405);
                exit('Méthode non autorisée.');
            }
            verifierJetonPlanning();
            $jour = filter_input(INPUT_POST, 'jour', FILTER_VALIDATE_INT);
            $creneau = $_POST['creneau'] ?? '';
            // le lundi vaut 0, c'est bien un jour valide
            if (!is_int($jour) || !isset($jours[$jour]) || !in_array($creneau, ['midi', 'soir'], true)) {
                http_response_code(400);
                exit('Jour ou créneau invalide.');
            }
            // La colonne portions_choisies est un INTEGER PostgreSQL.
            $portions = filter_input(INPUT_POST, 'portions', FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
            if (!is_int($portions)) {
                http_response_code(400);
                exit('Nombre de portions invalide. Saisissez un entier positif.');
            }
            try {
                $resultat = $modele->ajouterRepas($idUtilisateur, $idRecette, $jour, $creneau, $portions);
            } catch (PDOException $exception) {
                http_response_code(500);
                exit('Impossible d’ajouter le repas. Réessayez depuis la recette.');
            }
            if ($resultat === 'recette_absente') {
                http_response_code(404);
                exit('Recette introuvable.');
            }
            if ($resultat === 'occupe') {
                $_SESSION['message_planning'] = "$jours[$jour] $creneau est déjà occupé. Le repas prévu a été conservé.";
            } else {
                $_SESSION['message_planning'] = "Repas ajouté pour le créneau du " . strtolower($jours[$jour]) . " $creneau.";
            }
            header('Location: index.php?module=planning', true, 303);
            return;

        case 'modifier':
            $jour = filter_input(INPUT_GET, 'jour', FILTER_VALIDATE_INT);
            $creneau = $_GET['creneau'] ?? '';

            if (!is_int($jour) || !isset($jours[$jour]) || !in_array($creneau, ['midi', 'soir'], true)) {
                http_response_code(400);
                exit('Jour ou créneau invalide.');
            }

            $repas = $modele->recupererRepas($idUtilisateur, $debutSemaine);

            if (!isset($repas[$jour][$creneau])) {
                http_response_code(404);
                exit('Repas introuvable.');
            }

            $repasPrevu = $repas[$jour][$creneau];

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $recettes = $modele->recupererRecettes();
                require __DIR__ . '/../vue/modifier_repas.php';
                return;
            }

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Méthode non autorisée.');
            }

            verifierJetonPlanning();

            $idRecette = filter_input(INPUT_POST, 'recette', FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);

            $portions = filter_input(INPUT_POST, 'portions', FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);

            if (!is_int($idRecette) || !is_int($portions)) {
                http_response_code(400);
                exit('Recette ou nombre de portions invalide.');
            }

            if ($modele->modifierRepas($idUtilisateur, $debutSemaine, $jour, $creneau, $idRecette, $portions)) {
                $_SESSION['message_planning'] = 'Repas modifié.';
            } else {
                $_SESSION['message_planning'] = 'Impossible de modifier le repas.';
            }

            header('Location: index.php?module=planning&semaine=' . $semaine, true, 303);
            return;

        case 'sauvegarder':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Allow: POST');
                http_response_code(405);
                exit('Utilisez le formulaire du planning.');
            }
            verifierJetonPlanning();
            try {
                $modele->sauvegarderEtGenererCourses($idUtilisateur);
            } catch (PDOException $exception) {
                http_response_code(500);
                exit('La sauvegarde a échoué. Revenez au planning pour réessayer.');
            }
            // en rechargeant la page des courses on relit la liste sans relancer la sauvegarde
            header('Location: index.php?module=planning&action=courses', true, 303);
            return;

        case 'supprimer':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Allow: POST');
                http_response_code(405);
                exit('Méthode non autorisée.');
            }

            verifierJetonPlanning();

            $jour = filter_input(INPUT_POST, 'jour', FILTER_VALIDATE_INT);
            $creneau = $_POST['creneau'] ?? '';

            if (!is_int($jour) || !isset($jours[$jour]) || !in_array($creneau, ['midi', 'soir'], true)) {
                http_response_code(400);
                exit('Jour ou créneau invalide.');
            }

            if ($modele->supprimerRepas($idUtilisateur, $debutSemaine, $jour, $creneau)) {
                $_SESSION['message_planning'] = 'Repas supprimé.';
            } else {
                $_SESSION['message_planning'] = 'Repas introuvable.';
            }

            header('Location: index.php?module=planning&semaine=' . $semaine, true, 303);
            return;

        case 'courses':
            $courses = $modele->recupererCourses($idUtilisateur);
            require __DIR__ . '/../vue/courses.php';
            return;

        case 'cocherCourse':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Allow: POST');
                http_response_code(405);
                exit('Méthode non autorisée.');
            }
            verifierJetonPlanning();

            $idLigne = filter_input(INPUT_POST, 'id_ligne', FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
            $coche = !empty($_POST['coche']);

            if (!$idLigne) {
                http_response_code(400);
                exit('Identifiant de ligne invalide.');
            }
            try {
                $misAJour = $modele->mettreAJourCoche($idUtilisateur, $idLigne, $coche);
            } catch (PDOException $exception) {
                http_response_code(500);
                exit('Impossible de mettre à jour la ligne de courses.');
            }
            if (!$misAJour) {
                http_response_code(404);
                exit('Ligne de courses introuvable.');
            }
            header('Location: index.php?module=planning&action=courses', true, 303);
            exit;

        case 'exporterCourses':
            $courses = $modele->recupererCourses($idUtilisateur);
            if ($courses === null || empty($courses)) {
                http_response_code(404);
                exit('Aucune liste de courses à exporter.');
            }

            $lignes = ['Ma liste de courses de la semaine', ''];
            foreach ($courses as $ligne) {
                $quantite = str_replace('.', ',', (string) $ligne['quantite']);
                $etat = !empty($ligne['coche']) ? '[x]' : '[ ]';
                $lignes[] = $etat . ' ' . $ligne['nom'] . ' : ' . $quantite . ' ' . $ligne['unite'];
            }
            $contenu = implode("\n", $lignes) . "\n";

            header('Content-Type: text/plain; charset=UTF-8');
            header('Content-Disposition: attachment; filename="liste-courses.txt"');
            echo $contenu;
            exit;


        case 'index':
            break;

        default:
            http_response_code(404);
            exit('Action inconnue.');
    }


    $repas = $modele->recupererRepas($idUtilisateur, $debutSemaine);
    // le message ne doit apparaitre qu'une fois apres le retour au planning
    $message = $_SESSION['message_planning'] ?? '';
    unset($_SESSION['message_planning']);

    // la vue peut utiliser $repas et $jours car elle est incluse ici
    require __DIR__ . '/../vue/planning.php';
}
