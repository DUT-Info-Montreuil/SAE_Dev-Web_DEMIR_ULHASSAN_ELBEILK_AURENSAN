<?php
require_once __DIR__ . '/../modele/RecetteRepository.php';
require_once __DIR__ . '/../vue/RecetteVue.php';

class RecetteControleur
{
    private RecetteRepository $repository;
    private RecetteVue $vue;

    public function __construct(RecetteRepository $repository, RecetteVue $vue)
    {
        $this->repository = $repository;
        $this->vue = $vue;
    }

    public function detail(int $id): void
    {
        $recette = $this->repository->findById($id);
        $this->vue->afficherDetail($recette);
    }
}