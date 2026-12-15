<?php

// ouvre ou reprend la session pour retrouver le compte entre deux pages
session_start();

require_once __DIR__ . '/config/connexion.php';

// isset verifie si la valeur existe et nest pas null
// on garde un jeton par session pour verifier les formulaires
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// $_GET contient les parametres de l'adresse. ?? prend la valeur suivante si elle manque
$module = $_GET['module'] ?? (isset($_GET['route']) ? 'recettes' : 'accueil');
$action = $_GET['action'] ?? $_GET['route'] ?? 'index';

// on attend du texte pour retrouver le module et l'action
if (!is_string($module) || !is_string($action)) {
    http_response_code(400);
    exit('Adresse invalide.');
}

// le module choisit la partie du site, puis l'action choisit quoi faire dedans
switch ($module) {
    case 'accueil':
        require __DIR__ . '/vue/accueil.php';
        break;

    case 'utilisateur':
        require_once __DIR__ . '/modele/Utilisateur.php';
        require_once __DIR__ . '/controleur/ControleurUtilisateur.php';

        if (!in_array($action, ['inscription', 'connexion', 'deconnexion'], true)) {
            http_response_code(404);
            exit('Action inconnue.');
        }

        // on donne au controleur le modele qui lit et ecrit les comptes dans la base
        $controleur = new ControleurUtilisateur(new Utilisateur(getConnexion()));
        switch ($action) {
            case 'inscription':
                $controleur->inscription();
                break;
            case 'connexion':
                $controleur->connexion();
                break;
            case 'deconnexion':
                $controleur->deconnexion();
                break;
        }
        break;

    case 'recettes':
        require_once __DIR__ . '/controleur/RecetteControleur.php';

        // les deux modeles de recettes utilisent la meme connexion PDO
        $pdo = getConnexion();
        $controleur = new RecetteControleur(
            new RecetteModele($pdo),
            new RecetteRepository($pdo),
            new RecetteVue()
        );

        switch ($action) {
            case 'index':
            case 'liste':
                $controleur->consulterRecettesAvecFavoris();
                break;
            case 'suggestions':
                $controleur->consulterRecettes(true);
                break;
            case 'detail':
                // ex : id=2 ouvre la recette 2, on verifie que c'est bien un entier positif
                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if (!$id) {
                    http_response_code(400);
                    exit('Identifiant de recette invalide.');
                }
                $controleur->detail($id);
                break;
            // US10 (Mathis) : ajout aux favoris
            case 'ajouterFavori':
                $controleur->ajouterFavori();
                break;
            case 'favoris':
                $controleur->consulterFavoris();
                break;
            case 'supprimerFavori':
                $controleur->supprimerFavori();
                break;        
            // US14 (Mathis) : ajout d'un like
            case 'ajouterLike':
                $controleur->ajouterLike();
                break;
            case 'supprimerLike':
                $controleur->supprimerLike();
                break;
            case 'consulterLikes':
                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]);

                if (!$id) {
                    http_response_code(400);
                    exit('Identifiant de recette invalide.');
                }

                $controleur->consulterLikes($id);
                break;            
            // US13 (Mathis) : création et proposition d'une recette
            case 'creerRecette':
                $controleur->creerRecette();
                break;

            case 'mesRecettes':
                $controleur->consulterMesRecettes();
                break;

            case 'proposerRecette':
                $controleur->proposerRecette();
                break;          
            default:
                http_response_code(404);
                echo 'Action inconnue.';
                break;
        }
        break;

    case 'planning':
        require_once __DIR__ . '/controleur/ControleurPlanning.php';
        gererPlanning($action);
        break;

    default:
        http_response_code(404);
        echo 'Page introuvable.';
        break;
}
