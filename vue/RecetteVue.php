<?php
require_once __DIR__ . '/../modele/Recette.php';

class RecetteVue
{
    public function afficherDetail(?Recette $recette): void
    {
        echo '<!doctype html><html lang="fr"><head><meta charset="utf-8">';
        echo '<title>MealPlan</title></head><body>';

        if ($recette === null) {
            echo '<p>Cette recette n\'existe pas.</p>';
        } else {
            echo '<h1>' . htmlspecialchars($recette->getTitre()) . '</h1>';
            echo '<p>Catégorie : ' . htmlspecialchars($recette->getCategorie()) . '</p>';
            echo '<p>Temps de préparation : ' . $recette->getTempsPreparation() . ' min</p>';
            echo '<p>Pour ' . $recette->getPortionsReference() . ' portions</p>';

            echo '<h2>Ingrédients</h2><ul>';
            foreach ($recette->getIngredients() as $ingredient) {
                echo '<li>' . htmlspecialchars($ingredient['nom']) . ' : '
                    . htmlspecialchars($ingredient['quantite']) . ' '
                    . htmlspecialchars($ingredient['unite']) . '</li>';
            }
            echo '</ul>';

            echo '<h2>Étapes</h2>';
            echo '<p>' . htmlspecialchars($recette->getEtapes()) . '</p>';
        }

        echo '<p><a href="index.php">← Retour à la liste des recettes</a></p>';

        echo '</body></html>';
    }
}