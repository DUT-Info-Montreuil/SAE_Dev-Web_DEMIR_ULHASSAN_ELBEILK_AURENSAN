<?php // US10 (Mathis) : affichage des recettes favorites ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes favoris - MealPlan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main>
    <a href="index.php">Retour à l'accueil</a>
    <h1>Mes recettes favorites</h1>

    <?php if (empty($recettes)): ?>
        <p>Vous n'avez aucune recette favorite.</p>
    <?php else: ?>
        <ul class="recettes">
            <?php foreach ($recettes as $recette): ?>
                    <?php
                    $cheminImage = !empty($recette['image']) ? $recette['image'] : 'images/recettes/default.png';
                    ?>
                <li>
                    <img
                            src="<?= htmlspecialchars($cheminImage, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8') ?>"
                            onerror="this.onerror=null;this.src='images/recettes/default.png';"
                    >
                    <h2>
                        <a href="index.php?module=recettes&amp;action=detail&amp;id=<?= (int) $recette['id_recette'] ?>">
                            <?= htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </h2>
                    <p>
                        Catégorie : <?= htmlspecialchars($recette['categorie_nom'], ENT_QUOTES, 'UTF-8') ?> |
                        Préparation : <?= (int) $recette['temps_preparation'] ?> min |
                        Portions : <?= (int) $recette['portions_reference'] ?>
                    </p>

                    <?php // US10 (Mathis) : bouton de suppression d'un favori ?>
                    <form method="post" action="index.php?module=recettes&amp;action=supprimerFavori">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">

                        <input type="hidden" name="id_recette" value="<?= (int) $recette['id_recette'] ?>">

                        <button type="submit">Retirer des favoris</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <a href="index.php?module=recettes">Consulter les recettes</a>
</main>
</body>
</html>