<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MealPlan - Ajouter un repas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main>
        <a href="index.php?module=recettes&amp;action=detail&amp;id=<?= $recette->getId() ?>">Retour à la recette</a>
        <h1>Ajouter au planning</h1>
        <p><?= htmlspecialchars($recette->getTitre(), ENT_QUOTES, 'UTF-8') ?> · <?= $recette->getPortionsReference() ?> portions</p>
        <form method="post" action="index.php?module=planning&amp;action=ajouter&amp;id=<?= $recette->getId() ?>">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
            <fieldset>
                <legend>Semaine en cours</legend>
                <p>
                    <label for="jour">Jour</label>
                    <select id="jour" name="jour" required>
                        <?php foreach ($jours as $numero => $jour): ?>
                            <option value="<?= $numero ?>"><?= $jour ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>
                <p>
                    <label for="creneau">Créneau</label>
                    <select id="creneau" name="creneau" required>
                        <option value="midi">Midi</option>
                        <option value="soir">Soir</option>
                    </select>
                </p>
                <p>
                    <label for="portions">Nombre de portions</label>
                    <input type="number" id="portions" name="portions" min="1" max="2147483647"
                           value="<?= $recette->getPortionsReference() ?>" required>
                </p>
            </fieldset>
            <p><button type="submit">Ajouter le repas</button></p>
        </form>
    </main>
</body>
</html>
