<?php

class RecetteModele
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getRecettesEquipe(string $nom = '', ?int $idCategorie = null): array{
        // on prend les infos utiles pour la liste, avec le nom de la categorie grace au JOIN
        // pour R1 on garde les recettes validees de l'equipe, leur id_createur vaut NULL
        $sql = '
            SELECT
                r.id_recette,
                r.titre,
                r.temps_preparation,
                r.portions_reference,
                r.statut,
                r.image,
                c.nom AS categorie_nom,
                u.pseudo AS createur_pseudo
            FROM recette r
            INNER JOIN categorie c ON r.id_categorie = c.id_categorie
            LEFT JOIN utilisateur u ON r.id_createur = u.id_utilisateur
            WHERE r.statut = \'validee\' AND r.id_createur IS NULL
              AND POSITION(LOWER(:nom) IN LOWER(r.titre)) > 0
        ';

        $params = ['nom' => $nom];

        if ($idCategorie !== null) {
            $sql .= ' AND r.id_categorie = :id_categorie';
            $params['id_categorie'] = $idCategorie;
        }

        $sql .= ' ORDER BY r.id_recette DESC';

        // POSITION cherche le texte dans le titre. Une recherche vide garde toutes les recettes.
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        // FETCH_ASSOC donne des lignes indexees par nom de colonne, ex : $recette['titre']
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //ajout d'une recette aux favoris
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


    //ajout d'un like à une recette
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

    //suppression d'un like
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

    //récupération des identifiants des recettes favorites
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

    //récupération des recettes favorites de l'utilisateur
    public function getRecettesFavorites(int $idUtilisateur): array{
        $sql = '
            SELECT
                r.id_recette,
                r.titre,
                r.temps_preparation,
                r.portions_reference,
                r.image,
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

    //suppression d'une recette des favoris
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

    //calcul du nombre de likes d'une recette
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

    //vérification du like de l'utilisateur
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

    //récupération des catégories
    public function getCategories(): array{
        $sql = 'SELECT id_categorie, nom FROM categorie ORDER BY nom';

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    //récupération des ingrédients
    public function getIngredients(): array{
        $sql = 'SELECT id_ingredient, nom FROM ingredient ORDER BY nom';

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //création et proposition d'une recette
    public function creerRecette(
        string $titre,
        int $tempsPreparation,
        int $portions,
        string $etapes,
        int $idCategorie,
        int $idCreateur,
        array $ingredients
    ): int{
        $this->pdo->beginTransaction();

        try {
            $sql = '
                INSERT INTO recette (
                    titre, temps_preparation, portions_reference,
                    etapes_preparation, statut, id_categorie, id_createur
                )
                VALUES (
                    :titre, :temps, :portions,
                    :etapes, :statut, :categorie, :createur
                )
                RETURNING id_recette
            ';

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'titre' => $titre,
                'temps' => $tempsPreparation,
                'portions' => $portions,
                'etapes' => $etapes,
                'statut' => 'brouillon',
                'categorie' => $idCategorie,
                'createur' => $idCreateur
            ]);

            $idRecette = (int) $stmt->fetchColumn();

            $sql = '
                INSERT INTO composer (
                    id_recette, id_ingredient, quantite, unite
                )
                VALUES (
                    :recette, :ingredient, :quantite, :unite
                )
            ';

            $stmt = $this->pdo->prepare($sql);

            foreach ($ingredients as $ingredient) {
                $stmt->execute([
                    'recette' => $idRecette,
                    'ingredient' => $ingredient['id_ingredient'],
                    'quantite' => $ingredient['quantite'],
                    'unite' => $ingredient['unite']
                ]);
            }

            $this->pdo->commit();

            return $idRecette;

        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    //récupération des recettes de l'utilisateur
    public function getMesRecettes(int $idUtilisateur): array{
        $sql = '
            SELECT r.*, c.nom AS categorie_nom
            FROM recette r
            INNER JOIN categorie c ON r.id_categorie = c.id_categorie
            WHERE r.id_createur = :id_utilisateur
            ORDER BY r.id_recette DESC
        ';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_utilisateur' => $idUtilisateur]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //proposition d'une recette à la modération
    public function proposerRecette(int $idUtilisateur, int $idRecette): bool{
        $sql = '
            UPDATE recette
            SET statut = \'en_attente\'
            WHERE id_recette = :id_recette
            AND id_createur = :id_utilisateur
            AND statut = \'brouillon\'
        ';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id_recette' => $idRecette,
            'id_utilisateur' => $idUtilisateur
        ]);

        return $stmt->rowCount() > 0;
    }


}
