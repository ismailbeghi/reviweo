<?php
require_once __DIR__ . '/../src/bootstrap.php';
Auth::requireRole(Auth::CRITIQUE);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
Auth::csrfCheck();

$modele = new Critique();
$c = $modele->find((int) ($_POST['id'] ?? 0));

if ($c === null) {
    flash('danger', 'Critique introuvable.');
} elseif ((int) $c['id_user'] !== Auth::id() && !Auth::hasRole(Auth::ADMIN)) {
    http_response_code(403);
    exit('Tu ne peux supprimer que tes propres critiques.');
} else {
    $modele->delete((int) $c['id']);
    flash('success', 'Critique supprimée.');
}
redirect(Auth::hasRole(Auth::ADMIN) && str_contains($_SERVER['HTTP_REFERER'] ?? '', 'admin') ? 'admin/critiques.php' : 'dashboard.php');
