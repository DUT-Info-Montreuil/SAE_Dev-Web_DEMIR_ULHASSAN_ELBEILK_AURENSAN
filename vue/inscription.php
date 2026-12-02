<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MealPlan - Inscription</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>MealPlan</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="index.php?module=utilisateur&action=connexion">Connexion</a>
        </nav>
    </header>

    <main class="compte">
        <h2>Créer un compte</h2>
        <?php /* on affiche le message donne par le controleur si l'inscription a echoue */ ?>
        <?php if (!empty($erreur)) { ?>
            <p class="erreur">
                <?= htmlspecialchars($erreur, ENT_QUOTES, "UTF-8") ?>
            </p>
        <?php } ?>

        <form method="POST" action="index.php?module=utilisateur&action=inscription">

            <?php /* le controleur compare ce jeton a celui de la session */ ?>
            <input type="hidden" name="csrf"
                   value="<?= htmlspecialchars($_SESSION["csrf"], ENT_QUOTES, "UTF-8") ?>">

            <?php /* required et maxlength aident a remplir le formulaire, le controleur reverifie les valeurs */ ?>
            <label for="pseudo">Pseudo</label>
            <input type="text" id="pseudo" name="pseudo" maxlength="50" required>

            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" maxlength="150" required>

            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe"
                   name="mot_de_passe" minlength="8" required>

            <label for="confirmation">Confirmer le mot de passe</label>
            <input type="password" id="confirmation"
                   name="confirmation" required>

            <button type="submit">S'inscrire</button>

        </form>

        <p>
            Déjà un compte ?
            <a href="index.php?module=utilisateur&action=connexion">Se connecter</a>
        </p>
    </main>
</body>

</html>
