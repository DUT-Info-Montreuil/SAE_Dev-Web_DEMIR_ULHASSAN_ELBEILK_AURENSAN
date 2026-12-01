<?php

function getConnexion(): PDO{
    // local.php renvoie les infos de connexion propres a mon pc
    $config = require __DIR__ . '/local.php';

    $pdo = new PDO(
        "pgsql:host=" . $config["hote"] . ";port=" . $config["port"] . ";dbname=" . $config["base"], $config["utilisateur"], $config["mot_de_passe"]
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}