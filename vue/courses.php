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
        <a class="bouton" href="index.php?module=planning&amp;action=exporterCourses">
            Exporter ma liste de courses
        </a>
        <ul>
            <?php foreach ($courses as $ligne): ?>
                <li>
                    <form method="post" action="index.php?module=planning&amp;action=cocherCourse">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="id_ligne" value="<?= (int) $ligne['id_ligne'] ?>">
                        <input type="hidden" name="coche" value="0">
                        <label>
                            <input
                                    type="checkbox"
                                    name="coche"
                                    value="1"
                                    onchange="this.form.submit()"
                                    <?= !empty($ligne['coche']) ? 'checked' : '' ?>
                            >
                            <span><?= htmlspecialchars($ligne['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                            <strong>
                                <?= htmlspecialchars(str_replace('.', ',', (string) $ligne['quantite']), ENT_QUOTES, 'UTF-8') ?>
                                <?= htmlspecialchars($ligne['unite'], ENT_QUOTES, 'UTF-8') ?>
                            </strong>
                        </label>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
</body>
</html>