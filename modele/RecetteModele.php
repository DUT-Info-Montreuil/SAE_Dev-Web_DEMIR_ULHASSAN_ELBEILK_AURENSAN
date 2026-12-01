<?php

class RecetteModele
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getRecettesEquipe(): array
    {
        $sql = '
            SELECT
                r.id_recette,
                r.titre,
                r.temps_preparation,
                r.portions_reference,
                r.statut,
                c.nom AS categorie_nom,
                u.pseudo AS createur_pseudo
            FROM recette r
            INNER JOIN categorie c ON r.id_categorie = c.id_categorie
            LEFT JOIN utilisateur u ON r.id_createur = u.id_utilisateur
            ORDER BY r.id_recette DESC
        ';

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}