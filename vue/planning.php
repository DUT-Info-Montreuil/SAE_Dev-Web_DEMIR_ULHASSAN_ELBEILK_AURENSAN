<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MealPlan - Mon planning</title>
</head>
<body>
    <main>
        <a href="index.php">Retour à l’accueil</a>
        <h1>Mon planning</h1>

        <table>
            <caption>Semaine en cours</caption>
            <thead>
                <tr>
                    <th scope="col">Jour</th>
                    <th scope="col">Midi</th>
                    <th scope="col">Soir</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jours as $numero => $jour): ?>
                    <tr>
                        <th scope="row"><?= $jour ?></th>
                        <td><?= htmlspecialchars($repas[$numero]['midi'] ?? 'Aucun repas', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($repas[$numero]['soir'] ?? 'Aucun repas', ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
