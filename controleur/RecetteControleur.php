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
        $recettes = $this->modele->getRecettesEquipe($nom);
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

    // US10 (Mathis) : traitement de la suppression d'un favori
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

        header('Location: index.php?module=recettes&action=favoris');
        exit;
    }


}
