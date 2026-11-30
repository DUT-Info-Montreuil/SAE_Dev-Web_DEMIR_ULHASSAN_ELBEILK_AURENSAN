<?php

class Planning
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function recupererRepas(int $idUtilisateur): array
    {
        $requete = $this->pdo->prepare(
            "SELECT rp.date_repas - p.debut_semaine AS jour, rp.creneau, r.titre
             FROM planning p
             JOIN repas_planifie rp ON rp.id_planning = p.id_planning
             JOIN recette r ON r.id_recette = rp.id_recette
             WHERE p.id_utilisateur = :id_utilisateur
               AND p.debut_semaine = CAST(DATE_TRUNC('week', CURRENT_DATE) AS date)
               AND rp.date_repas BETWEEN p.debut_semaine AND p.debut_semaine + 6"
        );
        $requete->execute(['id_utilisateur' => $idUtilisateur]);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

        $repas = [];
        foreach ($lignes as $ligne) {
            $repas[$ligne['jour']][$ligne['creneau']] = $ligne['titre'];
        }

        return $repas;
    }
}
