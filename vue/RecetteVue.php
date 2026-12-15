<?php
require_once __DIR__ . '/../modele/Recette.php';

class RecetteVue
{
    public function afficherDetail(?Recette $recette): void
    {
        echo '<!doctype html><html lang="fr"><head><meta charset="utf-8">';
        echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
        echo '<title>MealPlan - Détail de la recette</title>';
        echo '<link rel="stylesheet" href="css/style.css">';
        echo '<link rel="stylesheet" href="css/likes.css">';
        echo '<script src="js/likes.js" defer></script>';
        echo '</head><body><main>';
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

            // US14 (Mathis) : affichage des likes dans la fiche détaillée
            echo '<div class="likes" data-id="' . $recette->getId() . '">';
            echo '<p class="compteur-likes">Chargement des likes...</p>';

            if (isset($_SESSION['id_utilisateur'])) {
                echo '<form method="post" action="index.php?module=recettes&amp;action=ajouterLike">';

                echo '<input type="hidden" name="csrf" value="'
                    . htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') . '">';

                echo '<input type="hidden" name="id_recette" value="'
                    . $recette->getId() . '">';

                echo '<button type="submit" class="bouton-like" disabled>J\'aime</button>';
                echo '</form>';
            }

            echo '</div>';
            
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

}
