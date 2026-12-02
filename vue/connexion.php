<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MealPlan - Connexion</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>MealPlan</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="index.php?module=utilisateur&action=inscription">Inscription</a>
        </nav>
    </header>

    <main class="compte">

        <h2>Se connecter</h2>

        <?php /* le controleur remplit $erreur si les infos ne passent pas ses verifications */ ?>
        <?php if (!empty($erreur)) { ?>
            <p class="erreur">
                <?= htmlspecialchars($erreur, ENT_QUOTES, "UTF-8") ?>
            </p>
        <?php } ?>

        <?php /* les champs sont envoyes dans $_POST, avec les cles donnees par leurs attributs name */ ?>
        <form method="POST" action="index.php?module=utilisateur&action=connexion">

            <?php /* champ invisible pour renvoyer le jeton de session avec le formulaire */ ?>
            <input type="hidden" name="csrf"
                   value="<?= htmlspecialchars($_SESSION["csrf"], ENT_QUOTES, "UTF-8") ?>">

            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" required>

            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>

            <button type="submit">Se connecter</button>

        </form>

        <p>
            Pas encore de compte ?
            <a href="index.php?module=utilisateur&action=inscription">
                S'inscrire
            </a>
        </p>

    </main>
</body>
</html>
