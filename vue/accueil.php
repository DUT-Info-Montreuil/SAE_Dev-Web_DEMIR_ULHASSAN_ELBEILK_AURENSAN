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
    <div class="marque">
        <a href="index.php">MealPlan</a>
    </div>
    <nav aria-label="Navigation principale">
        <a href="index.php">Accueil</a>
        <a href="index.php?module=recettes">Recettes</a>
        <a href="index.php?module=recettes&amp;action=favoris">Mes favoris</a>
        <a href="index.php?module=recettes&amp;action=creerRecette">Créer une recette</a>
        <a href="index.php?module=recettes&amp;action=mesRecettes">Mes recettes</a>
        <?php /* si l'id est en session on affiche les liens du compte, sinon connexion et inscription */ ?>
        <?php if (isset($_SESSION["id_utilisateur"])) { ?>
            <a href="index.php?module=planning">Mon planning</a>
            <span class="utilisateur-badge">
                    <?= htmlspecialchars($_SESSION["pseudo"], ENT_QUOTES, "UTF-8") ?>
                </span>
            <?php /* on utilise un formulaire pour la deconnexion afin d'envoyer le jeton avec le POST */ ?>
            <form method="POST" action="index.php?module=utilisateur&amp;action=deconnexion" class="form-inline">
                <input type="hidden" name="csrf"
                       value="<?= htmlspecialchars($_SESSION["csrf"], ENT_QUOTES, "UTF-8") ?>">
                <button type="submit">Déconnexion</button>
            </form>
        <?php } else { ?>
            <a href="index.php?module=utilisateur&amp;action=connexion">Connexion</a>
            <a class="bouton" href="index.php?module=utilisateur&amp;action=inscription">Inscription</a>
        <?php } ?>
    </nav>
</header>

<main class="accueil">
    <section class="hero">
        <?php if (isset($_SESSION["id_utilisateur"])) { ?>
            <h2>Bienvenue, <?= htmlspecialchars($_SESSION["pseudo"], ENT_QUOTES, "UTF-8") ?> !</h2>
            <p>
                Organisez vos repas de la semaine, parcourez les recettes de l'équipe et préparez votre liste de courses en toute simplicité.
            </p>
            <div class="hero-actions">
                <a class="bouton" href="index.php?module=planning">Accéder à mon planning</a>
                <a class="bouton bouton-secondaire" href="index.php?module=recettes">Explorer les recettes</a>
            </div>
        <?php } else { ?>
            <h2>Bienvenue sur MealPlan</h2>
            <p>
                Planifiez vos repas de la semaine, découvrez les recettes de l'équipe et préparez vos listes de courses en quelques clics.
            </p>
            <div class="hero-actions">
                <a class="bouton" href="index.php?module=utilisateur&amp;action=inscription">Créer un compte</a>
                <a class="bouton bouton-secondaire" href="index.php?module=recettes">Découvrir les recettes</a>
            </div>
        <?php } ?>
    </section>

    <section class="accueil-grille" aria-label="Fonctionnalités principales">
        <article class="carte-accueil">
            <h3>Recettes de l'équipe</h3>
            <p>Filtrez par catégorie, cherchez par nom ou temps de préparation et enregistrez vos coups de cœur.</p>
            <a class="bouton" href="index.php?module=recettes">Voir les recettes</a>
        </article>

        <article class="carte-accueil">
            <h3>Planning &amp; courses</h3>
            <p>Composez votre semaine de repas et générez votre liste de courses prête à cocher ou exporter.</p>
            <a class="bouton" href="index.php?module=planning">Ouvrir le planning</a>
        </article>

        <article class="carte-accueil">
            <h3>Vos créations</h3>
            <p>Proposez vos propres idées de recettes, gérez vos brouillons et retrouvez vos favoris au même endroit.</p>
            <a class="bouton" href="index.php?module=recettes&amp;action=creerRecette">Créer une recette</a>
        </article>
    </section>
</main>

<footer>
    <div class="footer-contenu">
        <p><strong>MealPlan</strong> — Planification de repas &amp; recettes d'équipe</p>
        <div class="footer-liens">
            <a href="index.php">Accueil</a>
            <a href="index.php?module=recettes">Recettes</a>
            <a href="index.php?module=planning">Planning</a>
        </div>
    </div>
</footer>
</body>
</html>