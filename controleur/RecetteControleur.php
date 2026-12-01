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
    public function consulterRecettes(): void
    {
        $recettes = $this->modele->getRecettesEquipe();
        require __DIR__ . '/../vue/recette_equipe.php';
    }

    // US04 (toi) : détail d'une recette
    public function detail(int $id): void
    {
        $recette = $this->repository->findById($id);
        $this->vue->afficherDetail($recette);
    }
}