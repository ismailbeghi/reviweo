<?php
// Like / unlike en AJAX. Répond en JSON.
require_once __DIR__ . '/../../src/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}
if (!Auth::check()) {
    http_response_code(401);
    echo json_encode(['error' => 'Connexion requise']);
    exit;
}
Auth::csrfCheck();

$id = (int) ($_POST['id'] ?? 0);
if ((new Critique())->find($id) === null) {
    http_response_code(404);
    echo json_encode(['error' => 'Critique introuvable']);
    exit;
}

echo json_encode((new Like())->toggle(Auth::id(), $id));
