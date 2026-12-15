<?php // US13 (Mathis) : formulaire de création d'une recette ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une recette - MealPlan</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/creerRecette.css">
    <script src="js/creerRecette.js" defer></script>
</head>
<body>
<main class="creation-recette">
    <a href="index.php">Retour à l'accueil</a>

    <h1>Créer et proposer une recette</h1>

    <form method="post" action="index.php?module=recettes&amp;action=creerRecette">

        <input type="hidden" name="csrf"
               value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">

        <label for="titre">Nom de la recette</label>
        <input type="text" id="titre" name="titre" maxlength="150" required>

        <label for="categorie">Catégorie</label>
        <select id="categorie" name="categorie" required>
            <option value="">Choisir une catégorie</option>

            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id_categorie'] ?>">
                    <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="temps">Temps de préparation (min)</label>
        <input type="number" id="temps" name="temps" min="1" required>

        <label for="portions">Nombre de portions</label>
        <input type="number" id="portions" name="portions" min="1" required>

        <h2>Ingrédients</h2>

        <div id="ingredients">
            <div class="ingredient">

                <select name="ingredients[0][id_ingredient]" required>
                    <option value="">Choisir un ingrédient</option>

                    <?php foreach ($ingredientsDisponibles as $ingredient): ?>
                        <option value="<?= (int) $ingredient['id_ingredient'] ?>">
                            <?= htmlspecialchars($ingredient['nom'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="number" name="ingredients[0][quantite]"
                       placeholder="Quantité" min="0.01" step="0.01" required>

                <select name="ingredients[0][unite]" required>
                    <option value="g">Grammes</option>
                    <option value="ml">Millilitres</option>
                    <option value="unite">Pièces</option>
                </select>

                <button type="button" class="supprimer-ingredient">
                    Supprimer
                </button>

            </div>
        </div>

        <button type="button" id="ajouter-ingredient">
            Ajouter un ingrédient
        </button>

        <label for="etapes">Étapes de préparation</label>
        <textarea id="etapes" name="etapes" rows="6" required></textarea>

        <button type="submit">Enregistrer ma recette</button>

    </form>
</main>
</body>
</html>