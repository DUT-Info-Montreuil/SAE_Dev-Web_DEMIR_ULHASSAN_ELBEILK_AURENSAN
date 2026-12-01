<?php
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/Recette.php';

class RecetteRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getConnexion();
    }

    public function findById(int $id): ?Recette
    {
        $requete = $this->pdo->prepare(
            "SELECT r.id_recette, r.titre, r.temps_preparation, r.portions_reference,
                    r.etapes_preparation, c.nom AS categorie
             FROM recette r
             JOIN categorie c ON c.id_categorie = r.id_categorie
             WHERE r.id_recette = :id AND r.statut = 'validee'"
        );
        $requete->execute(["id" => $id]);
        $ligne = $requete->fetch(PDO::FETCH_ASSOC);

        if ($ligne === false) {
            return null;
        }

        $ingredients = $this->findIngredients($id);
        return Recette::fromLigne($ligne, $ingredients);
    }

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