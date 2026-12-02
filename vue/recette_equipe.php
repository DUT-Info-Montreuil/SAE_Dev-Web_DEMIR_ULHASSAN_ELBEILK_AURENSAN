<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recettes de l'équipe - MealPlan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main>
<a href="index.php">Retour à l’accueil</a>
<h1>Recettes de l'équipe</h1>

<?php /* $recettes vient du controleur, si la liste est vide on affiche un message */ ?>
<?php if (empty($recettes)): ?>
    <p>Aucune recette à afficher pour le moment.</p>
<?php else: ?>
    <ul class="recettes">
        <?php /* une carte de la liste par recette retournee par le modele */ ?>
        <?php foreach ($recettes as $recette): ?>
            <li>
                <h2>
                    <?php /* le clic envoie l'id dans l'adresse, &amp; donne le & dans le lien HTML */ ?>
                    <a href="index.php?module=recettes&amp;action=detail&amp;id=<?= (int) $recette['id_recette'] ?>">
                        <?= htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </h2>
                <p>
                    Catégorie : <?= htmlspecialchars($recette['categorie_nom'], ENT_QUOTES, 'UTF-8') ?> |
                    Préparation : <?= htmlspecialchars((string) $recette['temps_preparation'], ENT_QUOTES, 'UTF-8') ?> min |
                    Portions : <?= htmlspecialchars((string) $recette['portions_reference'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <p>
                    Proposée par : <?= htmlspecialchars($recette['createur_pseudo'] ?? 'Équipe', ENT_QUOTES, 'UTF-8') ?> |
                    Statut : <?= htmlspecialchars($recette['statut'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
</main>
</body>
</html>
