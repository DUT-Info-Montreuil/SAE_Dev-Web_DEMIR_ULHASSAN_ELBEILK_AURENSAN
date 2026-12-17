<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recettes de l'équipe - MealPlan</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/likes.css">
    <script src="js/recherche.js" defer></script>
    <script src="js/filtreTemps.js" defer></script>
    <script src="js/likes.js" defer></script>
</head>
<body>
<main>
    <a href="index.php">Retour à l’accueil</a>
    <h1>Recettes de l'équipe</h1>

    <form method="get" action="index.php" role="search">
        <input type="hidden" name="module" value="recettes">

        <label for="categorie">Catégorie</label>
        <select id="categorie" name="categorie">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $categorie): ?>
                <?php $idCat = (int) $categorie['id_categorie']; ?>
                <option value="<?= $idCat ?>"<?= ($idCategorie === $idCat) ? ' selected' : '' ?>>
                    <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="nom">Nom de la recette</label>
        <input type="search" id="nom" name="nom" list="suggestions" maxlength="150"
               value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>">
        <datalist id="suggestions"></datalist>

        <button type="submit">Filtrer</button>
        <?php if ($nom !== '' || $idCategorie !== null): ?>
            <a href="index.php?module=recettes">Toutes les recettes</a>
        <?php endif; ?>
    </form>


    <!-- US11 (Mathis) : filtre par temps de préparation -->
    <form id="filtre-temps">
        <label for="duree">Temps de préparation maximum (min)</label>
        <input type="number" id="duree" min="1" required>
        <button type="submit">Filtrer</button>
        <button type="reset">Réinitialiser</button>
    </form>


    <?php /* $recettes vient du controleur, si la liste est vide on affiche un message */ ?>
    <?php if (empty($recettes)): ?>
        <p><?= ($nom === '' && $idCategorie === null) ? 'Aucune recette à afficher pour le moment.' : 'Aucune recette ne correspond aux filtres sélectionnés.' ?></p>
    <?php else: ?>
        <ul class="recettes">
            <?php /* une carte de la liste par recette retournee par le modele */ ?>
            <?php foreach ($recettes as $recette): ?>
                <?php
                $cheminImage = !empty($recette['image']) ? $recette['image'] : 'images/recettes/default.png';
                ?>
                <li data-duree="<?= (int) $recette['temps_preparation'] ?>">
                    <img
                            src="<?= htmlspecialchars($cheminImage, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8') ?>"
                            onerror="this.onerror=null;this.src='images/recettes/default.png';"
                    >
                    <h2>
                        <?php /* le clic envoie l'id dans l'adresse, &amp; donne le & dans le lien HTML */ ?>
                        <a href="index.php?module=recettes&amp;action=detail&amp;id=<?= (int) $recette['id_recette'] ?>">
                            <?= htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </h2>
                    <p>
                        Catégorie : <?= htmlspecialchars($recette['categorie_nom'], ENT_QUOTES, 'UTF-8') ?> |
                        Préparation : <?= htmlspecialchars((string) $recette['temps_preparation'], ENT_QUOTES, 'UTF-8') ?> min |
                        Portions : <?= htmlspecialchars((string) $recette['portions_reference'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                    <p>
                        Proposée par : <?= htmlspecialchars($recette['createur_pseudo'] ?? 'Équipe', ENT_QUOTES, 'UTF-8') ?> |
                        Statut : <?= htmlspecialchars($recette['statut'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                    <?php  ?>
                    <?php if (isset($_SESSION['id_utilisateur'])): ?>
                        <form method="post" action="index.php?module=recettes&amp;action=ajouterFavori">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">

                            <input type="hidden" name="id_recette" value="<?= (int) $recette['id_recette'] ?>">
                            <?php if (in_array((int) $recette['id_recette'], $this->idsFavoris, true)): ?>
                                <button type="submit" name="retour" value="liste" formaction="index.php?module=recettes&amp;action=supprimerFavori">
                                    Retirer des favoris
                                </button>
                            <?php else: ?>
                                <button type="submit">Ajouter aux favoris</button>
                            <?php endif; ?>
                        </form>
                    <?php endif; ?>

                    <?php ?>
                    <div class="likes" data-id="<?= (int) $recette['id_recette'] ?>">

                        <p class="compteur-likes">Chargement des likes...</p>

                        <?php if (isset($_SESSION['id_utilisateur'])): ?>
                            <form method="post" action="index.php?module=recettes&amp;action=ajouterLike">

                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">

                                <input type="hidden" name="id_recette" value="<?= (int) $recette['id_recette'] ?>">

                                <button type="submit" class="bouton-like" disabled>
                                    J'aime
                                </button>

                            </form>
                        <?php endif; ?>

                    </div>

                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
</body>
</html>
