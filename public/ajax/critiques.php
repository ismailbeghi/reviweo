<?php
// Renvoie uniquement les cartes HTML (appelé par fetch() depuis app.js)
require_once __DIR__ . '/../../src/bootstrap.php';

$critiques = (new Critique())->search(
    trim($_GET['q'] ?? ''),
    (int) ($_GET['categorie'] ?? 0),
    Auth::id()
);
include __DIR__ . '/../partials/critique_cards.php';
