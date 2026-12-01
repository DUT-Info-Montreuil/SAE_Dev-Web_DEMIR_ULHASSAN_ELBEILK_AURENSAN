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
            ORDER BY r.id_recette DESC
        ';

        // query suffit ici car la requete n'a pas de parametre venant de l'adresse
        $stmt = $this->pdo->query($sql);

        // FETCH_ASSOC donne des lignes indexees par nom de colonne, ex : $recette['titre']
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
