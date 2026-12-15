<?php
require_once __DIR__ . '/../../src/bootstrap.php';
Auth::requireRole(Auth::ADMIN);

$modele = new Categorie();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfCheck();
    $action = $_POST['action'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'creer' && $nom !== '') {
            $modele->create($nom);
            flash('success', 'Catégorie ajoutée.');
        } elseif ($action === 'renommer' && $nom !== '') {
            $modele->rename($id, $nom);
            flash('success', 'Catégorie renommée.');
        } elseif ($action === 'supprimer') {
            $modele->delete($id);
            flash('success', 'Catégorie supprimée.');
        }
    } catch (PDOException $e) {
        flash('danger', 'Cette catégorie existe déjà.'); // contrainte UNIQUE
    }
    redirect('admin/categories.php');
}

$categories = $modele->all();
$titrePage = 'Admin – Catégories';
include __DIR__ . '/../partials/header.php';
?>
<h1 class="mb-3">Gestion des catégories</h1>
<form method="post" class="row g-2 mb-3"><?= Auth::csrfField() ?>
    <input type="hidden" name="action" value="creer">
    <div class="col-md-6"><input name="nom" class="form-control" placeholder="Nouvelle catégorie" required maxlength="100"></div>
    <div class="col-auto"><button class="btn btn-primary">Ajouter</button></div>
</form>
<div class="card shadow-sm"><ul class="list-group list-group-flush">
<?php foreach ($categories as $cat): ?>
<li class="list-group-item d-flex gap-2 align-items-center">
    <form method="post" class="d-flex gap-2 flex-grow-1"><?= Auth::csrfField() ?>
        <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>"><input type="hidden" name="action" value="renommer">
        <input name="nom" class="form-control form-control-sm" value="<?= e($cat['nom']) ?>" required maxlength="100">
        <button class="btn btn-sm btn-outline-primary">Renommer</button>
    </form>
    <form method="post" onsubmit="return confirm('Supprimer cette catégorie ?')"><?= Auth::csrfField() ?>
        <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>"><input type="hidden" name="action" value="supprimer">
        <button class="btn btn-sm btn-outline-danger">Supprimer</button></form>
</li>
<?php endforeach; ?>
</ul></div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
