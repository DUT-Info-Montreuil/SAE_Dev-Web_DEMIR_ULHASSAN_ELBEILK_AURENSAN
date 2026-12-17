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
        <p>
            <a href="index.php?module=planning&amp;semaine=<?= $semaine - 1 ?>">
                Semaine précédente
            </a>
            |
            <a href="index.php?module=planning">
                Semaine actuelle
            </a>
            |
            <a href="index.php?module=planning&amp;semaine=<?= $semaine + 1 ?>">
                Semaine suivante
            </a>
        </p>
        <?php if ($message !== ''): ?>
            <p role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <p><a href="index.php?module=recettes">Choisir une recette à ajouter</a></p>

        <table>
            <caption>
                Semaine du <?= date('d/m/Y', strtotime($debutSemaine)) ?>
                au <?= date('d/m/Y', strtotime($finSemaine)) ?>
            </caption>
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
                        <th scope="row">
                            <?= $jour ?>
                            <?= date('d/m', strtotime("+$numero days", strtotime($debutSemaine))) ?>
                        </th>
                        <?php foreach (['midi', 'soir'] as $creneau): ?>
                            <td>
                                <?php if (isset($repas[$numero][$creneau])): ?>
                                    <?php $repasPrevu = $repas[$numero][$creneau]; ?>
                                    <?= htmlspecialchars($repasPrevu['titre'], ENT_QUOTES, 'UTF-8') ?><br>
                                    <small><?= (int) $repasPrevu['portions_choisies'] ?> portion<?= $repasPrevu['portions_choisies'] > 1 ? 's' : '' ?></small>
                                    <br>
                                    <a href="index.php?module=planning&amp;action=modifier&amp;semaine=<?= $semaine ?>&amp;jour=<?= $numero ?>&amp;creneau=<?= $creneau ?>">
                                        Modifier
                                    </a>
                                    <form method="post" action="index.php?module=planning&amp;action=supprimer&amp;semaine=<?= $semaine ?>">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="jour" value="<?= $numero ?>">
                                        <input type="hidden" name="creneau" value="<?= $creneau ?>">
                                        <button type="submit">Supprimer</button>
                                    </form>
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
