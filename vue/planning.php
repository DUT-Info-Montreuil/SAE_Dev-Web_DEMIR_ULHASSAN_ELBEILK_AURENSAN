<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MealPlan - Mon planning</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main>
        <a href="index.php">Retour à l’accueil</a>
        <h1>Mon planning</h1>
        <?php if ($message !== ''): ?>
            <p role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <p><a href="index.php?module=recettes">Choisir une recette à ajouter</a></p>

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
                <?php /* foreach passe sur les 7 jours dans l'ordre et donne leur numero de 0 a 6 */ ?>
                <?php foreach ($jours as $numero => $jour): ?>
                    <tr>
                        <th scope="row"><?= $jour ?></th>
                        <?php /* ?? affiche Aucun repas quand la case midi ou soir manque dans le tableau */ ?>
                        <td><?= htmlspecialchars($repas[$numero]['midi'] ?? 'Aucun repas', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($repas[$numero]['soir'] ?? 'Aucun repas', ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <form method="post" action="index.php?module=planning&amp;action=sauvegarder">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">Sauvegarder le planning et générer la liste de courses</button>
        </form>
        <p><a href="index.php?module=planning&amp;action=courses">Voir ma liste de courses</a></p>
    </main>
</body>
</html>
