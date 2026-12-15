<?php
// Chargé au début de CHAQUE page : config, autoload des classes, session.
require_once __DIR__ . '/../config/config.php';

spl_autoload_register(function (string $classe) {
    $fichier = __DIR__ . '/' . $classe . '.php';
    if (is_file($fichier)) {
        require_once $fichier;
    }
});

require_once __DIR__ . '/helpers.php';

Auth::start();
Auth::refresh(); // recharge le rôle depuis la BDD (si un admin l'a changé)
