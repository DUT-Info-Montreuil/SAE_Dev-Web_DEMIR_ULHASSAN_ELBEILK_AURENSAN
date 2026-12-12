<?php // US13 (Mathis) : affichage des recettes personnelles ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes recettes - MealPlan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main>
    <a href="index.php">Retour à l'accueil</a>

    <h1>Mes recettes</h1>

    <a href="index.php?module=recettes&amp;action=creerRecette">
        Créer une recette
    </a>

    <?php if (empty($recettes)): ?>
        <p>Vous n'avez créé aucune recette.</p>
    <?php else: ?>
        <ul class="recettes">
            <?php foreach ($recettes as $recette): ?>
                <li>
                    <h2>
                        <?= htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8') ?>
                    </h2>

                    <p>
                        Catégorie : <?= htmlspecialchars($recette['categorie_nom'], ENT_QUOTES, 'UTF-8') ?> |
                        Préparation : <?= (int) $recette['temps_preparation'] ?> min |
                        Portions : <?= (int) $recette['portions_reference'] ?>
                    </p>

                    <p>
                        Statut : <?= htmlspecialchars($recette['statut'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <?php if ($recette['statut'] === 'brouillon'): ?>
                        <form method="post" action="index.php?module=recettes&amp;action=proposerRecette">

                            <input type="hidden" name="csrf"
                                   value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">

                            <input type="hidden" name="id_recette"
                                   value="<?= (int) $recette['id_recette'] ?>">

                            <button type="submit">
                                Proposer à la modération
                            </button>

                        </form>
                    <?php elseif ($recette['statut'] === 'en_attente'): ?>
                        <p>Votre recette est en attente de validation.</p>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
</body>
</html>