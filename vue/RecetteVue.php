<?php
require_once __DIR__ . '/../modele/Recette.php';

class RecetteVue
{
    public function afficherDetail(?Recette $recette): void
    {
        echo '<!doctype html><html lang="fr"><head><meta charset="utf-8">';
        echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
        echo '<title>MealPlan - Détail de la recette</title>';
        echo '<link rel="stylesheet" href="css/style.css"></head><body><main>';
        echo '<a href="index.php?module=recettes">Retour aux recettes</a>';

        // null veut dire qu'il n'y a pas de recette a afficher pour cette adresse
        if ($recette === null) {
            echo '<p>Cette recette n\'existe pas.</p>';
        } else {
            // htmlspecialchars fait afficher le texte des donnees sans l'interpreter comme du HTML
            echo '<h1>' . htmlspecialchars($recette->getTitre()) . '</h1>';
            echo '<p>Catégorie : ' . htmlspecialchars($recette->getCategorie()) . '</p>';
            echo '<p>Temps de préparation : ' . $recette->getTempsPreparation() . ' min</p>';
            echo '<p>Pour ' . $recette->getPortionsReference() . ' portions</p>';

            echo '<h2>Ingrédients</h2><ul>';
            // on fait une ligne de la liste HTML pour chaque ingredient
            foreach ($recette->getIngredients() as $ingredient) {
                echo '<li>' . htmlspecialchars($ingredient['nom']) . ' : '
                    . htmlspecialchars($ingredient['quantite']) . ' '
                    . htmlspecialchars($ingredient['unite']) . '</li>';
            }
            echo '</ul>';

            echo '<h2>Étapes</h2>';
            echo '<p>' . htmlspecialchars($recette->getEtapes()) . '</p>';
            echo '<a class="bouton" href="index.php?module=planning&amp;action=ajouter&amp;id='
                . $recette->getId() . '">Ajouter au planning</a>';
        }

        echo '</main></body></html>';
    }

    // US14 (Mathis) : affichage du bouton et du compteur de likes
    public function afficherLikes(int $idRecette, int $nombreLikes, bool $aDejaLike): void{
        echo '<p>Nombre de likes : ' . $nombreLikes . '</p>';

        if (isset($_SESSION['id_utilisateur'])) {

            $action = $aDejaLike ? 'supprimerLike' : 'ajouterLike';
            $texte = $aDejaLike ? 'Retirer mon like' : 'J\'aime';

            echo '<form method="post" action="index.php?module=recettes&amp;action=' . $action . '">';

            echo '<input type="hidden" name="csrf" value="'
                . htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') . '">';

            echo '<input type="hidden" name="id_recette" value="' . $idRecette . '">';

            echo '<button type="submit">' . $texte . '</button>';

            echo '</form>';
        }
    }
}
