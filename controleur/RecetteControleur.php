<?php
require_once __DIR__ . '/../modele/RecetteModele.php';
require_once __DIR__ . '/../modele/RecetteRepository.php';
require_once __DIR__ . '/../vue/RecetteVue.php';

class RecetteControleur
{
    private RecetteModele $modele;
    private RecetteRepository $repository;
    private RecetteVue $vue;
    private array $idsFavoris = [];

    public function __construct(RecetteModele $modele, RecetteRepository $repository, RecetteVue $vue)
    {
        $this->modele = $modele;
        $this->repository = $repository;
        $this->vue = $vue;
    }


    // US02 (Alina) : liste des recettes de l'équipe
    public function consulterRecettes(bool $suggestions = false): void
    {
        $nom = $_GET['nom'] ?? '';
        // Un titre contient au maximum 150 caractères. PostgreSQL attend du texte UTF-8 sans caractère nul.
        if (!is_string($nom) || !preg_match('/\A[^\x00]{0,150}\z/u', $nom)) {
            http_response_code(400);
            exit('Recherche invalide.');
        }
        $nom = trim($nom);

        $categorieBrute = $_GET['categorie'] ?? '';
        $idCategorie = null;
        if ($categorieBrute !== '') {
            if (!is_string($categorieBrute)) {
                http_response_code(400);
                exit('Catégorie invalide.');
            }
            $valide = filter_var(
                $categorieBrute,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1, 'max_range' => 2147483647]]
            );
            if ($valide === false) {
                http_response_code(400);
                exit('Catégorie invalide.');
            }
            $idCategorie = $valide;
        }

        $categories = $this->modele->getCategories();
        $recettes = $this->modele->getRecettesEquipe($nom, $idCategorie);

        if ($suggestions) {
            // Pendant la saisie, le navigateur a seulement besoin des titres.
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array_column($recettes, 'titre'));
            return;
        }
        require __DIR__ . '/../vue/recette_equipe.php';
    }

    // US04 (Ali) : détail d'une recette
    public function detail(int $id): void
    {
        // le repository renvoie une Recette ou null si elle ne peut pas etre affichee
        $recette = $this->repository->findById($id);
        if ($recette === null) {
            http_response_code(404);
        }
        $this->vue->afficherDetail($recette);
    }

    // US10 (Mathis) : traitement de l'ajout d'une recette aux favoris
    public function ajouterFavori(): void{
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: index.php?module=utilisateur&action=connexion');
            exit;
        }

        $jeton = $_POST['csrf'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !is_string($jeton) ||
            !hash_equals($_SESSION['csrf'], $jeton)) {
            http_response_code(403);
            exit('Requête invalide.');
        }

        $idRecette = filter_input(INPUT_POST, 'id_recette',
            FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (!$idRecette) {
            http_response_code(400);
            exit('Identifiant de recette invalide.');
        }

        if ($this->repository->findById($idRecette) === null) {
            http_response_code(404);
            exit('Recette introuvable.');
        }

        $this->modele->ajouterFavori(
            $_SESSION['id_utilisateur'],
            $idRecette
        );

        header('Location: index.php?module=recettes&action=liste');
        exit;
    }

    // US10 (Mathis) : consultation des recettes favorites
    public function consulterFavoris(): void{
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: index.php?module=utilisateur&action=connexion');
            exit;
        }

        $recettes = $this->modele->getRecettesFavorites(
            $_SESSION['id_utilisateur']
        );

        require __DIR__ . '/../vue/favoris.php';
    }

    // US10 (Mathis) : consultation des recettes avec les favoris
    public function consulterRecettesAvecFavoris(): void{
        if (isset($_SESSION['id_utilisateur'])) {
            $this->idsFavoris = array_map('intval',
                $this->modele->getIdsFavoris($_SESSION['id_utilisateur'])
            );
        }

        $this->consulterRecettes();
    }

    public function supprimerFavori(): void{
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: index.php?module=utilisateur&action=connexion');
            exit;
        }

        $jeton = $_POST['csrf'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !isset($_SESSION['csrf']) ||
            !is_string($jeton) ||
            !hash_equals($_SESSION['csrf'], $jeton)) {
            http_response_code(403);
            exit('Requête invalide.');
        }

        $idRecette = filter_input(INPUT_POST, 'id_recette',
            FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (!$idRecette) {
            http_response_code(400);
            exit('Identifiant de recette invalide.');
        }

        $this->modele->supprimerFavori(
            $_SESSION['id_utilisateur'],
            $idRecette
        );

        $retour = $_POST['retour'] ?? 'favoris';
        $url = ($retour === 'liste')
            ? 'index.php?module=recettes&action=liste'
            : 'index.php?module=recettes&action=favoris';

        header('Location: ' . $url);
        exit;
    }

        //traitement de l'ajout d'un like
    public function ajouterLike(): void{
        $this->gererLike(true);
    }

    //traitement de la suppression d'un like
    public function supprimerLike(): void{
        $this->gererLike(false);
    }

    //gestion et sécurisation des likes
    private function gererLike(bool $ajout): void{
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: index.php?module=recettes&action=liste');
            exit;
        }

        $jeton = $_POST['csrf'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !isset($_SESSION['csrf']) ||
            !is_string($jeton) ||
            !hash_equals($_SESSION['csrf'], $jeton)) {
            http_response_code(403);
            exit('Requête invalide.');
        }

        $idRecette = filter_input(INPUT_POST, 'id_recette',
            FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (!$idRecette) {
            http_response_code(400);
            exit('Identifiant de recette invalide.');
        }

        if ($this->repository->findById($idRecette) === null) {
            http_response_code(404);
            exit('Recette introuvable.');
        }

        $idUtilisateur = $_SESSION['id_utilisateur'];

        if ($ajout) {
            $this->modele->ajouterLike($idUtilisateur, $idRecette);
        } else {
            $this->modele->supprimerLike($idUtilisateur, $idRecette);
        }

        $this->consulterLikes($idRecette);
        exit;
    }

    //consultation d'une recette avec ses likes
    public function detailAvecLikes(int $id): void{
        $recette = $this->repository->findById($id);

        if ($recette === null) {
            http_response_code(404);
            $this->vue->afficherDetail(null);
            return;
        }

        $nombreLikes = $this->modele->compterLikes($id);
        $aDejaLike = false;

        if (isset($_SESSION['id_utilisateur'])) {
            $aDejaLike = $this->modele->aDejaLike(
                $_SESSION['id_utilisateur'], $id
            );
        }

        $this->vue->afficherDetail($recette, $nombreLikes, $aDejaLike);
    }

    //récupération des informations sur les likes
    public function consulterLikes(int $idRecette): void{
        header('Content-Type: application/json; charset=utf-8');

        if ($this->repository->findById($idRecette) === null) {
            http_response_code(404);
            echo json_encode(['erreur' => 'Recette introuvable.']);
            return;
        }

        $nombreLikes = $this->modele->compterLikes($idRecette);
        $aDejaLike = false;

        if (isset($_SESSION['id_utilisateur'])) {
            $aDejaLike = $this->modele->aDejaLike(
                $_SESSION['id_utilisateur'],
                $idRecette
            );
        }

        echo json_encode([
            'nombreLikes' => $nombreLikes,
            'aDejaLike' => $aDejaLike
        ]);
    }



    //création d'une recette
    public function creerRecette(): void{
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: index.php?module=utilisateur&action=connexion');
            exit;
        }

        $categories = $this->modele->getCategories();
        $ingredientsDisponibles = $this->modele->getIngredients();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Vérification du jeton CSRF
            $jeton = $_POST['csrf'] ?? '';

            if (!isset($_SESSION['csrf']) ||
                !is_string($jeton) ||
                !hash_equals($_SESSION['csrf'], $jeton)) {
                http_response_code(403);
                exit('Requête invalide.');
            }

            // Récupération des données du formulaire
            $titre = $_POST['titre'] ?? '';
            $etapes = $_POST['etapes'] ?? '';

            $temps = filter_input(INPUT_POST, 'temps', FILTER_VALIDATE_INT);
            $portions = filter_input(INPUT_POST, 'portions', FILTER_VALIDATE_INT);
            $categorie = filter_input(INPUT_POST, 'categorie', FILTER_VALIDATE_INT);

            $ingredients = $_POST['ingredients'] ?? [];

            // Vérification des informations de la recette
            if (!is_string($titre) || trim($titre) === '' ||
                !preg_match('/\A[^\x00]{1,150}\z/u', $titre) ||
                !is_string($etapes) || trim($etapes) === '' ||
                str_contains($etapes, "\0") || !preg_match('//u', $etapes) ||
                !$temps || $temps < 1 || $temps > 2147483647 ||
                !$portions || $portions < 1 || $portions > 2147483647 ||
                !$categorie ||
                !in_array($categorie, array_column($categories, 'id_categorie')) ||
                !is_array($ingredients) || empty($ingredients)) {
                http_response_code(400);
                exit('Informations de la recette invalides.');
            }

            $idsIngredients = [];

            // Vérification des ingrédients
            foreach ($ingredients as $ingredient) {
                if (!is_array($ingredient)) {
                    http_response_code(400);
                    exit('Ingrédient invalide.');
                }

                $id = filter_var(
                    $ingredient['id_ingredient'] ?? null,
                    FILTER_VALIDATE_INT
                );

                $quantite = filter_var(
                    $ingredient['quantite'] ?? null,
                    FILTER_VALIDATE_FLOAT
                );

                $unite = $ingredient['unite'] ?? '';

                if (!$id || $id < 1 ||
                    !in_array($id, array_column($ingredientsDisponibles, 'id_ingredient')) ||
                    $quantite === false || !is_finite($quantite) || $quantite <= 0 ||
                    !in_array($unite, ['g', 'ml', 'unite'], true) ||
                    in_array($id, $idsIngredients, true)) {
                    http_response_code(400);
                    exit('Ingrédient invalide ou en double.');
                }

                $idsIngredients[] = $id;
            }

            // Enregistrement de la recette
            $this->modele->creerRecette(
                trim($titre),
                $temps,
                $portions,
                trim($etapes),
                $categorie,
                $_SESSION['id_utilisateur'],
                $ingredients
            );

            header('Location: index.php?module=recettes&action=mesRecettes');
            exit;
        }

        require __DIR__ . '/../vue/creer_recette.php';
    }


    //consultation des recettes personnelles
    public function consulterMesRecettes(): void{
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: index.php?module=utilisateur&action=connexion');
            exit;
        }

        $recettes = $this->modele->getMesRecettes(
            $_SESSION['id_utilisateur']
        );

        require __DIR__ . '/../vue/mes_recettes.php';
    }

    //proposition d'une recette à la modération
    public function proposerRecette(): void{
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: index.php?module=utilisateur&action=connexion');
            exit;
        }

        $jeton = $_POST['csrf'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !isset($_SESSION['csrf']) ||
            !is_string($jeton) ||
            !hash_equals($_SESSION['csrf'], $jeton)) {
            http_response_code(403);
            exit('Requête invalide.');
        }

        $idRecette = filter_input(INPUT_POST, 'id_recette',
            FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (!$idRecette) {
            http_response_code(400);
            exit('Identifiant de recette invalide.');
        }

        if (!$this->modele->proposerRecette(
            $_SESSION['id_utilisateur'], $idRecette
        )) {
            http_response_code(403);
            exit('Impossible de proposer cette recette.');
        }

        header('Location: index.php?module=recettes&action=mesRecettes');
        exit;
    }

}
