<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MealPlan - Accueil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>MealPlan</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="index.php?module=recettes">Recettes</a>
            <a href="index.php?module=recettes&amp;action=favoris">Mes favoris</a>
            <a href="index.php?module=recettes&amp;action=creerRecette">
                Créer une recette
            </a>
            <a href="index.php?module=recettes&amp;action=mesRecettes">
                Mes recettes
            </a>
            <?php /* si l'id est en session on affiche les liens du compte, sinon connexion et inscription */ ?>
            <?php if (isset($_SESSION["id_utilisateur"])) { ?>
                <a href="index.php?module=planning">Mon planning</a>
                <span>
                    <?php /* <?= c'est la version courte de echo. htmlspecialchars affiche le pseudo comme du texte */ ?>
                    <?= htmlspecialchars($_SESSION["pseudo"], ENT_QUOTES, "UTF-8") ?>
                </span>
                <?php /* on utilise un formulaire pour la deconnexion afin d'envoyer le jeton avec le POST */ ?>
                <form method="POST" action="index.php?module=utilisateur&action=deconnexion">

                    <input type="hidden" name="csrf"
                           value="<?= htmlspecialchars($_SESSION["csrf"], ENT_QUOTES, "UTF-8") ?>">

                    <button type="submit">Déconnexion</button>

                </form>

            <?php } else { ?>

                <a href="index.php?module=utilisateur&action=connexion">Connexion</a>

                <a href="index.php?module=utilisateur&action=inscription">Inscription</a>

            <?php } ?>
        </nav>
    </header>

    <main class="accueil">
        <?php if (isset($_SESSION["id_utilisateur"])) { ?>

            <h2>
                Bienvenue, <?= htmlspecialchars($_SESSION["pseudo"], ENT_QUOTES, "UTF-8") ?> !
            </h2>

            <p>Organisez vos repas de la semaine avec MealPlan.</p>

        <?php } else { ?>

            <h2>Bienvenue sur MealPlan</h2>

            <p>Planifiez vos repas, découvrez des recettes et préparez vos listes de courses.</p>

            <a class="bouton" href="index.php?module=utilisateur&action=inscription">
                Créer un compte
            </a>

        <?php } ?>
    </main>
</body>
</html>
