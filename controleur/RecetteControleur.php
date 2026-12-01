<?php

require_once __DIR__ . '/../modele/RecetteModele.php';

class RecetteControleur
{
    private RecetteModele $modele;

    public function __construct(PDO $pdo)
    {
        $this->modele = new RecetteModele($pdo);
    }

    public function consulterRecettes(): void
    {
        $recettes = $this->modele->getRecettesEquipe();

        require __DIR__ . '/../vue/recette_equipe.php';
    }
}