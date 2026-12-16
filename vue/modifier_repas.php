<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MealPlan - Modifier un repas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main>
    <a href="index.php?module=planning&amp;semaine=<?= $semaine ?>">
        Retour au planning
    </a>

    <h1>Modifier un repas</h1>

    <p><?= $jours[$jour] ?> - <?= $creneau ?></p>

    <form method="post" action="index.php?module=planning&amp;action=modifier&amp;semaine=<?= $semaine ?>&amp;jour=<?= $jour ?>&amp;creneau=<?= $creneau ?>">

        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">

        <p>
            <label for="recette">Recette</label>
            <select id="recette" name="recette" required>
                <?php foreach ($recettes as $recette): ?>
                    <option value="<?= (int) $recette['id_recette'] ?>"
                        <?= $recette['id_recette'] == $repasPrevu['id_recette'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="portions">Nombre de portions</label>
            <input type="number" id="portions" name="portions"
                   min="1" max="2147483647"
                   value="<?= (int) $repasPrevu['portions_choisies'] ?>" required>
        </p>

        <button type="submit">Modifier le repas</button>
    </form>
</main>
</body>
</html>