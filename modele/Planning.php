<?php

class Planning
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function recupererRepas(int $idUtilisateur, string $debutSemaine): array
    {
        // on relie le planning au repas et le repas a la recette pour avoir son titre
        // la difference entre la date du repas et le lundi donne un numero de jour de 0 a 6
        // la requete garde juste la semaine en cours et les repas du compte connecte
        $requete = $this->pdo->prepare(
            "SELECT rp.date_repas - p.debut_semaine AS jour, rp.creneau, r.titre, rp.portions_choisies, rp.id_recette
             FROM planning p
             JOIN repas_planifie rp ON rp.id_planning = p.id_planning
             JOIN recette r ON r.id_recette = rp.id_recette
             WHERE p.id_utilisateur = :id_utilisateur
               AND p.debut_semaine = :debut_semaine
               AND rp.date_repas BETWEEN p.debut_semaine AND p.debut_semaine + 6"
        );
        // on passe l'id a part, PDO le place dans le parametre :id_utilisateur
        $requete->execute([
            'id_utilisateur' => $idUtilisateur,
            'debut_semaine' => $debutSemaine
        ]);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

        // chaque case du planning contient le titre et les portions du repas
        $repas = [];
        foreach ($lignes as $ligne) {
            $repas[$ligne['jour']][$ligne['creneau']] = $ligne;
        }

        return $repas;
    }

    // US06 et US08 utilisent le meme planning pour un compte et une semaine
    private function creerPlanningSiAbsent(int $idUtilisateur): void
    {
        $planning = $this->pdo->prepare(
            "INSERT INTO planning (id_utilisateur, debut_semaine)
             VALUES (:utilisateur, CAST(DATE_TRUNC('week', CURRENT_DATE) AS date))
             ON CONFLICT (id_utilisateur, debut_semaine) DO NOTHING"
        );
        $planning->execute(['utilisateur' => $idUtilisateur]);
    }

    public function ajouterRepas(int $idUtilisateur, int $idRecette, int $jour, string $creneau, int $portions): string
    {
        $this->pdo->beginTransaction();
        try {
            // on verifie que la recette fait toujours partie du catalogue
            $recette = $this->pdo->prepare(
                "SELECT id_recette FROM recette
                 WHERE id_recette = :recette AND statut = 'validee' AND id_createur IS NULL
                 FOR SHARE"
            );
            $recette->execute(['recette' => $idRecette]);
            if ($recette->fetchColumn() === false) {
                $this->pdo->rollBack();
                return 'recette_absente';
            }

            $this->creerPlanningSiAbsent($idUtilisateur);
            // le jour 0 correspond au lundi. La contrainte UNIQUE protege aussi contre un double clic
            $repas = $this->pdo->prepare(
                "INSERT INTO repas_planifie (id_planning, date_repas, creneau, id_recette, portions_choisies)
                 SELECT id_planning, debut_semaine + CAST(:jour AS integer), :creneau, :recette, :portions
                 FROM planning
                 WHERE id_utilisateur = :utilisateur
                   AND debut_semaine = CAST(DATE_TRUNC('week', CURRENT_DATE) AS date)
                 ON CONFLICT (id_planning, date_repas, creneau) DO NOTHING"
            );
            $repas->execute([
                'jour' => $jour, 'creneau' => $creneau, 'recette' => $idRecette,
                'portions' => $portions, 'utilisateur' => $idUtilisateur
            ]);
            $this->pdo->commit();
            return $repas->rowCount() === 1 ? 'ajoute' : 'occupe';
        } catch (PDOException $exception) {
            $this->pdo->rollBack();
            throw $exception;
        }
    }

    public function supprimerRepas(int $idUtilisateur, string $debutSemaine, int $jour, string $creneau): bool
    {
        $requete = $this->pdo->prepare(
            "DELETE FROM repas_planifie
         WHERE id_planning IN (
             SELECT id_planning FROM planning
             WHERE id_utilisateur = :utilisateur
             AND debut_semaine = :semaine
         )
         AND date_repas = CAST(:debut AS date) + CAST(:jour AS integer)
         AND creneau = :creneau"
        );

        $requete->execute([
            'utilisateur' => $idUtilisateur,
            'semaine' => $debutSemaine,
            'debut' => $debutSemaine,
            'jour' => $jour,
            'creneau' => $creneau
        ]);

        return $requete->rowCount() === 1;
    }

    public function sauvegarderEtGenererCourses(int $idUtilisateur): void
    {
        // la sauvegarde et le calcul des courses doivent reussir ensemble
        $this->pdo->beginTransaction();
        try {
            // les repas affiches sont deja en base. Si le planning existe, on garde ses repas
            $this->creerPlanningSiAbsent($idUtilisateur);

            // une seule liste par semaine et par compte, meme si on reclique sur le bouton
            $liste = $this->pdo->prepare(
                "INSERT INTO liste_courses (id_planning, date_generation)
                 SELECT id_planning, CURRENT_DATE FROM planning
                 WHERE id_utilisateur = :utilisateur
                   AND debut_semaine = CAST(DATE_TRUNC('week', CURRENT_DATE) AS date)
                 ON CONFLICT (id_planning) DO UPDATE SET date_generation = CURRENT_DATE
                 RETURNING id_liste"
            );
            $liste->execute(['utilisateur' => $idUtilisateur]);
            $idListe = $liste->fetchColumn();

            // on recalcule depuis les repas de la semaine, sans ajouter les anciens totaux
            $effacer = $this->pdo->prepare('DELETE FROM ligne_courses WHERE id_liste = :liste');
            $effacer->execute(['liste' => $idListe]);

            // ex : 150 g pour 2 portions donnent 225 g pour 3 portions
            // GROUP BY rassemble le meme ingredient en g, et garde sa ligne en ml a part
            $ingredients = $this->pdo->prepare(
                'INSERT INTO ligne_courses (id_liste, id_ingredient, unite, quantite)
                 SELECT l.id_liste, c.id_ingredient, c.unite,
                        SUM(c.quantite * rp.portions_choisies / r.portions_reference)
                 FROM liste_courses l
                 JOIN planning p ON p.id_planning = l.id_planning
                 JOIN repas_planifie rp ON rp.id_planning = p.id_planning
                 JOIN recette r ON r.id_recette = rp.id_recette
                 JOIN composer c ON c.id_recette = r.id_recette
                 WHERE l.id_liste = :liste
                   AND rp.date_repas BETWEEN p.debut_semaine AND p.debut_semaine + 6
                 GROUP BY l.id_liste, c.id_ingredient, c.unite'
            );
            $ingredients->execute(['liste' => $idListe]);
            $this->pdo->commit();
        } catch (PDOException $exception) {
            // si un calcul echoue, on retrouve la liste telle qu'elle etait avant le clic
            $this->pdo->rollBack();
            throw $exception;
        }
    }

    public function recupererRecettes(): array
    {
        $requete = $this->pdo->prepare(
            "SELECT id_recette, titre FROM recette
         WHERE statut = 'validee' AND id_createur IS NULL
         ORDER BY titre"
        );
        $requete->execute();

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function modifierRepas(int $idUtilisateur, string $debutSemaine, int $jour, string $creneau, int $idRecette, int $portions): bool
    {
        $requete = $this->pdo->prepare(
            "UPDATE repas_planifie
         SET id_recette = :recette, portions_choisies = :portions
         WHERE id_planning IN (
             SELECT id_planning FROM planning
             WHERE id_utilisateur = :utilisateur
             AND debut_semaine = :semaine
         )
         AND date_repas = CAST(:debut AS date) + CAST(:jour AS integer)
         AND creneau = :creneau
         AND EXISTS (
             SELECT 1 FROM recette
             WHERE id_recette = :recette_verifiee
             AND statut = 'validee' AND id_createur IS NULL
         )"
        );

        $requete->execute([
            'recette' => $idRecette,
            'portions' => $portions,
            'utilisateur' => $idUtilisateur,
            'semaine' => $debutSemaine,
            'debut' => $debutSemaine,
            'jour' => $jour,
            'creneau' => $creneau,
            'recette_verifiee' => $idRecette
        ]);

        return $requete->rowCount() === 1;
    }

    public function recupererCourses(int $idUtilisateur): ?array
    {
        $liste = $this->pdo->prepare(
            "SELECT l.id_liste FROM liste_courses l
             JOIN planning p ON p.id_planning = l.id_planning
             WHERE p.id_utilisateur = :utilisateur
               AND p.debut_semaine = CAST(DATE_TRUNC('week', CURRENT_DATE) AS date)"
        );
        $liste->execute(['utilisateur' => $idUtilisateur]);
        $idListe = $liste->fetchColumn();
        if ($idListe === false) {
            // null = pas encore generee ; un tableau vide = liste generee sans ingredient
            return null;
        }

        $lignes = $this->pdo->prepare(
            'SELECT lc.id_ligne, i.nom, TRIM_SCALE(lc.quantite) AS quantite, lc.unite, lc.coche
             FROM ligne_courses lc
             JOIN ingredient i ON i.id_ingredient = lc.id_ingredient
             WHERE lc.id_liste = :liste
             ORDER BY i.nom, lc.unite'
        );
        $lignes->execute(['liste' => $idListe]);
        $resultats = $lignes->fetchAll(PDO::FETCH_ASSOC);

        foreach ($resultats as &$ligne) {
            $ligne['id_ligne'] = (int) $ligne['id_ligne'];
            $ligne['coche'] = filter_var($ligne['coche'], FILTER_VALIDATE_BOOLEAN);
        }
        unset($ligne);

        return $resultats;
    }

    public function mettreAJourCoche(int $idUtilisateur, int $idLigne, bool $coche): bool
    {
        $requete = $this->pdo->prepare(
            "UPDATE ligne_courses lc
             SET coche = :coche
             FROM liste_courses l
             JOIN planning p ON p.id_planning = l.id_planning
             WHERE lc.id_ligne = :id_ligne
               AND lc.id_liste = l.id_liste
               AND p.id_utilisateur = :id_utilisateur
               AND p.debut_semaine = CAST(DATE_TRUNC('week', CURRENT_DATE) AS date)"
        );
        $requete->bindValue(':coche', $coche, PDO::PARAM_BOOL);
        $requete->bindValue(':id_ligne', $idLigne, PDO::PARAM_INT);
        $requete->bindValue(':id_utilisateur', $idUtilisateur, PDO::PARAM_INT);
        $requete->execute();

        return $requete->rowCount() > 0;
    }

}
