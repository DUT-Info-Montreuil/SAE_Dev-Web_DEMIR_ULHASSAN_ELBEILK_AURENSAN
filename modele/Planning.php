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
        // on relie le planning au repas et le repas a la recette pour avoir son titre
        // la difference entre la date du repas et le lundi donne un numero de jour de 0 a 6
        // la requete garde juste la semaine en cours et les repas du compte connecte
        $requete = $this->pdo->prepare(
            "SELECT rp.date_repas - p.debut_semaine AS jour, rp.creneau, r.titre
             FROM planning p
             JOIN repas_planifie rp ON rp.id_planning = p.id_planning
             JOIN recette r ON r.id_recette = rp.id_recette
             WHERE p.id_utilisateur = :id_utilisateur
               AND p.debut_semaine = CAST(DATE_TRUNC('week', CURRENT_DATE) AS date)
               AND rp.date_repas BETWEEN p.debut_semaine AND p.debut_semaine + 6"
        );
        // on passe l'id a part, PDO le place dans le parametre :id_utilisateur
        $requete->execute(['id_utilisateur' => $idUtilisateur]);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

        // on range les titres par jour puis par creneau, ex : $repas[0]['midi'] pour lundi midi
        $repas = [];
        foreach ($lignes as $ligne) {
            $repas[$ligne['jour']][$ligne['creneau']] = $ligne['titre'];
        }

        return $repas;
    }
}
