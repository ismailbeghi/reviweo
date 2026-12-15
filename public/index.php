<?php
require_once __DIR__ . '/../src/bootstrap.php';

$q         = trim($_GET['q'] ?? '');
$categorie = (int) ($_GET['categorie'] ?? 0);
$critiques = (new Critique())->search($q, $categorie, Auth::id());
$categories = (new Categorie())->all();

$titrePage = 'Critiques';
include __DIR__ . '/partials/header.php';
?>
<h1 class="mb-4">Les dernières critiques</h1>

<!-- Le filtrage se fait en JavaScript (fetch) sans recharger la page -->
<form id="filter-form" class="row g-2 mb-4" data-endpoint="<?= url('ajax/critiques.php') ?>">
    <div class="col-md-6">
        <input type="search" name="q" class="form-control" placeholder="Rechercher une critique…" value="<?= e($q) ?>">
    </div>
    <div class="col-md-4">
        <select name="categorie" class="form-select">
            <option value="0">Toutes les catégories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= $categorie === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-primary">Filtrer</button></div>
</form>

<div id="critiques-list" class="row g-3">
    <?php include __DIR__ . '/partials/critique_cards.php'; ?>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
