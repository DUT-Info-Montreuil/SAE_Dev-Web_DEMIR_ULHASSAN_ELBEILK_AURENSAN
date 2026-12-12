<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MealPlan - Ma liste de courses</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="courses">
        <a href="index.php?module=planning">Retour à mon planning</a>
        <h1>Ma liste de courses de la semaine</h1>
        <?php if ($courses === null): ?>
            <p>Vous pouvez générer votre première liste depuis le planning.</p>
        <?php elseif (empty($courses)): ?>
            <p>Votre planning est sauvegardé. Il n’y a aucun ingrédient à acheter cette semaine.</p>
        <?php else: ?>
            <button type="button" onclick="window.print()">
                Imprimer ma liste de courses
            </button>
            <ul>
                <?php foreach ($courses as $ligne): ?>
                    <li>
                        <label>
                            <input type="checkbox">
                            <span><?= htmlspecialchars($ligne['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                            <strong>
                                <?= htmlspecialchars(str_replace('.', ',', $ligne['quantite']), ENT_QUOTES, 'UTF-8') ?>
                                <?= htmlspecialchars($ligne['unite'], ENT_QUOTES, 'UTF-8') ?>
                            </strong>
                        </label>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
</body>
</html>
