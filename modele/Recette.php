<?php

class recette
{
    private ?int $id;
    private string $titre;
    private string $categorie;
    private int $tempsPreparation;
    private int $portionsReference;
    private string $etapes;
    private array $ingredients;

    public function __construct(?int $id = NULL)
    {
        $this->id = $id;
    }

    public static function fromLigne(array $ligne, array $ingredients): self
    {
        $recette = new self((int) $ligne['id_recette']);
        $recette->titre = $ligne['titre'];
        $recette->categorie = $ligne['categorie'];
        $recette->tempsPreparation = (int) $ligne['temps_preparation'];
        $recette->portionsReference = (int) $ligne['portions_reference'];
        $recette->etapes = $ligne['etapes_preparation'];
        $recette->ingredients = $ingredients;
        return $recette;
    }

    public function getId(): int { return $this->id; }
    public function getTitre(): string { return $this->titre; }
    public function getCategorie(): string { return $this->categorie; }
    public function getTempsPreparation(): int { return $this->tempsPreparation; }
    public function getPortionsReference(): int { return $this->portionsReference; }
    public function getEtapes(): string { return $this->etapes; }
    public function getIngredients(): array { return $this->ingredients; }
}