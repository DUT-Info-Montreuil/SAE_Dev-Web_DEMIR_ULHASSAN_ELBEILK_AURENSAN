<?php
require_once __DIR__ . '/../modele/RecetteModele.php';
require_once __DIR__ . '/../modele/RecetteRepository.php';
require_once __DIR__ . '/../vue/RecetteVue.php';

class RecetteControleur
{
    private RecetteModele $modele;
    private RecetteRepository $repository;
    private RecetteVue $vue;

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
}
