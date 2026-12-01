<?php
require_once __DIR__ . '/Recette.php';

class RecetteRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById(int $id): ?Recette
    {
        // on prepare la requete puis on passe l'id a part
        // on applique le meme filtre que sur la liste pour les recettes de l'equipe
        $requete = $this->pdo->prepare(
            "SELECT r.id_recette, r.titre, r.temps_preparation, r.portions_reference,
                    r.etapes_preparation, c.nom AS categorie
             FROM recette r
             JOIN categorie c ON c.id_categorie = r.id_categorie
             WHERE r.id_recette = :id AND r.statut = 'validee' AND r.id_createur IS NULL"
        );
        $requete->execute(["id" => $id]);
        // fetch lit une seule ligne et renvoie false s'il n'y en a pas
        $ligne = $requete->fetch(PDO::FETCH_ASSOC);

        if ($ligne === false) {
            return null;
        }

        // on charge les ingredients de cette recette avant de fabriquer l'objet
        $ingredients = $this->findIngredients($id);
        return Recette::fromLigne($ligne, $ingredients);
    }

    // composer fait le lien entre la recette et les ingredients, avec la quantite et l'unite
    private function findIngredients(int $idRecette): array
    {
        $requete = $this->pdo->prepare(
            "SELECT i.nom, co.quantite, co.unite
             FROM composer co
             JOIN ingredient i ON i.id_ingredient = co.id_ingredient
             WHERE co.id_recette = :id
             ORDER BY i.nom"
        );
        $requete->execute(["id" => $idRecette]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
}
