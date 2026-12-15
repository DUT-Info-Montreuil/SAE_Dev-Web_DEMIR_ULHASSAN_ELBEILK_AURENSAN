<?php

class RecetteModele
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getRecettesEquipe(string $nom = ''): array{
        // on prend les infos utiles pour la liste, avec le nom de la categorie grace au JOIN
        // pour R1 on garde les recettes validees de l'equipe, leur id_createur vaut NULL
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
            WHERE r.statut = \'validee\' AND r.id_createur IS NULL
              AND POSITION(LOWER(:nom) IN LOWER(r.titre)) > 0
            ORDER BY r.id_recette DESC
        ';

        // POSITION cherche le texte dans le titre. Une recherche vide garde toutes les recettes.
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['nom' => $nom]);

        // FETCH_ASSOC donne des lignes indexees par nom de colonne, ex : $recette['titre']
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // US10 (Mathis) : ajout d'une recette aux favoris
    public function ajouterFavori(int $idUtilisateur, int $idRecette): bool{
        $sql = '
        INSERT INTO favori (id_utilisateur, id_recette)
        VALUES (:id_utilisateur, :id_recette)
        ON CONFLICT (id_utilisateur, id_recette) DO NOTHING
        ';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_recette' => $idRecette
        ]);

        return $stmt->rowCount() > 0;
    }


    // US14 (Mathis) : ajout d'un like à une recette
    public function ajouterLike(int $idUtilisateur, int $idRecette): bool{
        $sql = '
            INSERT INTO aimer (id_utilisateur, id_recette)
            VALUES (:id_utilisateur, :id_recette)
            ON CONFLICT (id_utilisateur, id_recette) DO NOTHING
        ';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_recette' => $idRecette
        ]);

        return $stmt->rowCount() > 0;
    }

    // US14 (Mathis) : suppression d'un like
    public function supprimerLike(int $idUtilisateur, int $idRecette): bool{
        $sql = '
            DELETE FROM aimer
            WHERE id_utilisateur = :id_utilisateur
            AND id_recette = :id_recette
        ';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_recette' => $idRecette
        ]);

        return $stmt->rowCount() > 0;
    }

    // US10 (Mathis) : récupération des identifiants des recettes favorites
    public function getIdsFavoris(int $idUtilisateur): array{
        $sql = '
            SELECT id_recette
            FROM favori
            WHERE id_utilisateur = :id_utilisateur
        ';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id_utilisateur' => $idUtilisateur
        ]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // US10 (Mathis) : récupération des recettes favorites de l'utilisateur
    public function getRecettesFavorites(int $idUtilisateur): array{
        $sql = '
            SELECT
                r.id_recette,
                r.titre,
                r.temps_preparation,
                r.portions_reference,
                c.nom AS categorie_nom
            FROM favori f
            INNER JOIN recette r ON f.id_recette = r.id_recette
            INNER JOIN categorie c ON r.id_categorie = c.id_categorie
            WHERE f.id_utilisateur = :id_utilisateur
            AND r.statut = \'validee\'
            ORDER BY r.titre
        ';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_utilisateur' => $idUtilisateur]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // US10 (Mathis) : suppression d'une recette des favoris
    public function supprimerFavori(int $idUtilisateur, int $idRecette): bool{
        $sql = '
            DELETE FROM favori
            WHERE id_utilisateur = :id_utilisateur
            AND id_recette = :id_recette
        ';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_recette' => $idRecette
        ]);

        return $stmt->rowCount() > 0;
    }

    // US14 (Mathis) : calcul du nombre de likes d'une recette
    public function compterLikes(int $idRecette): int{
        $sql = '
            SELECT COUNT(*)
            FROM aimer
            WHERE id_recette = :id_recette
        ';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_recette' => $idRecette]);

        return (int) $stmt->fetchColumn();
    }

    // US14 (Mathis) : vérification du like de l'utilisateur
    public function aDejaLike(int $idUtilisateur, int $idRecette): bool{
        $sql = '
            SELECT 1
            FROM aimer
            WHERE id_utilisateur = :id_utilisateur
            AND id_recette = :id_recette
        ';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_recette' => $idRecette
        ]);

        return $stmt->fetchColumn() !== false;
    }


}
