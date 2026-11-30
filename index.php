<?php

session_start();

$module = $_GET['module'] ?? 'accueil';

if ($module === 'planning') {
    require __DIR__ . '/controleur/ControleurPlanning.php';
    afficherPlanning();
} elseif ($module === 'accueil') {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>MealPlan</title>
    </head>
    <body>
        <h1>MealPlan</h1>
        <a href="index.php?module=planning">Consulter mon planning</a>
    </body>
    </html>
    <?php
} else {
    die('Page introuvable.');
}
