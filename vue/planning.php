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
                        <?php foreach (['midi', 'soir'] as $creneau): ?>
                            <td>
                                <?php if (isset($repas[$numero][$creneau])): ?>
                                    <?php $repasPrevu = $repas[$numero][$creneau]; ?>
                                    <?= htmlspecialchars($repasPrevu['titre'], ENT_QUOTES, 'UTF-8') ?><br>
                                    <small><?= (int) $repasPrevu['portions_choisies'] ?> portion<?= $repasPrevu['portions_choisies'] > 1 ? 's' : '' ?></small>
                                <?php else: ?>
                                    Aucun repas
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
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
