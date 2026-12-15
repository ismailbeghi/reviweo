<?php
// Création ET modification d'une critique (même formulaire)
require_once __DIR__ . '/../src/bootstrap.php';
Auth::requireRole(Auth::CRITIQUE);

$modele = new Critique();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$existante = null;

if ($id > 0) {
    $existante = $modele->find($id);
    if ($existante === null) {
        http_response_code(404);
        exit('Critique introuvable.');
    }
    // Seul l'auteur (ou un admin) peut modifier
    if ((int) $existante['id_user'] !== Auth::id() && !Auth::hasRole(Auth::ADMIN)) {
        http_response_code(403);
        exit('Tu ne peux modifier que tes propres critiques.');
    }
}

$toutesCategories = (new Categorie())->all();
$idsValides = array_map('intval', array_column($toutesCategories, 'id'));

$titre   = $existante['titre']   ?? '';
$contenu = $existante['contenu'] ?? '';
$note    = (int) ($existante['note'] ?? 3);
$cochees = $existante ? $modele->categorieIds($id) : [];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfCheck();
    $titre   = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $note    = (int) ($_POST['note'] ?? 0);
    // On ne garde que des catégories qui existent vraiment
    $cochees = array_values(array_intersect(array_map('intval', $_POST['categories'] ?? []), $idsValides));

    if (mb_strlen($titre) < 3 || mb_strlen($titre) > 150) {
        $erreurs[] = 'Le titre doit faire entre 3 et 150 caractères.';
    }
    if (mb_strlen($contenu) < 20) {
        $erreurs[] = 'La critique doit faire au moins 20 caractères.';
    }
    if ($note < 1 || $note > 5) {
        $erreurs[] = 'La note doit être comprise entre 1 et 5.';
    }

    if (!$erreurs) {
        if ($existante) {
            $modele->update($id, $titre, $contenu, $note, $cochees);
            flash('success', 'Critique modifiée.');
        } else {
            $id = $modele->create(Auth::id(), $titre, $contenu, $note, $cochees);
            flash('success', 'Critique publiée !');
        }
        redirect('critique.php?id=' . $id);
    }
}

$titrePage = $existante ? 'Modifier la critique' : 'Nouvelle critique';
include __DIR__ . '/partials/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8">
<h1 class="mb-3"><?= e($titrePage) ?></h1>
<?php foreach ($erreurs as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="card card-body shadow-sm">
    <?= Auth::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <div class="mb-3"><label class="form-label">Titre</label><input name="titre" class="form-control" required value="<?= e($titre) ?>"></div>
    <div class="mb-3"><label class="form-label">Note</label>
        <select name="note" class="form-select w-auto">
            <?php for ($i = 1; $i <= 5; $i++): ?><option value="<?= $i ?>" <?= $note === $i ? 'selected' : '' ?>><?= $i ?> – <?= noteEtoiles($i) ?></option><?php endfor; ?>
        </select></div>
    <div class="mb-3"><label class="form-label">Catégories</label><div>
        <?php foreach ($toutesCategories as $cat): ?>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="categories[]" id="cat<?= (int) $cat['id'] ?>" value="<?= (int) $cat['id'] ?>" <?= in_array((int) $cat['id'], $cochees, true) ? 'checked' : '' ?>>
                <label class="form-check-label" for="cat<?= (int) $cat['id'] ?>"><?= e($cat['nom']) ?></label>
            </div>
        <?php endforeach; ?></div></div>
    <div class="mb-3"><label class="form-label">Ta critique</label><textarea name="contenu" rows="10" class="form-control" required><?= e($contenu) ?></textarea></div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary"><?= $existante ? 'Enregistrer' : 'Publier' ?></button>
        <a class="btn btn-outline-secondary" href="<?= url('dashboard.php') ?>">Annuler</a>
    </div>
</form>
</div></div>
<?php include __DIR__ . '/partials/footer.php'; ?>
