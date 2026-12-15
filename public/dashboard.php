<?php
require_once __DIR__ . '/../src/bootstrap.php';
Auth::requireRole(Auth::CRITIQUE);

$critiques = new Critique();
$stats = $critiques->stats(Auth::id());
$mesCritiques = $critiques->search('', 0, Auth::id(), Auth::id());

$titrePage = 'Mon tableau de bord';
include __DIR__ . '/partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Mon tableau de bord</h1>
    <a class="btn btn-primary" href="<?= url('critique_form.php') ?>">+ Nouvelle critique</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card text-center shadow-sm"><div class="card-body">
        <div class="display-6"><?= (int) $stats['nb_critiques'] ?></div><div class="text-muted">Critiques publiées</div></div></div></div>
    <div class="col-md-4"><div class="card text-center shadow-sm"><div class="card-body">
        <div class="display-6">♥ <?= (int) $stats['total_likes'] ?></div><div class="text-muted">Likes reçus</div></div></div></div>
    <div class="col-md-4"><div class="card text-center shadow-sm"><div class="card-body">
        <div class="display-6"><?= e((string) $stats['note_moyenne']) ?>/5</div><div class="text-muted">Note moyenne donnée</div></div></div></div>
</div>

<div class="table-responsive card shadow-sm">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Titre</th><th>Note</th><th>Likes</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($mesCritiques as $c): ?>
        <tr>
            <td><a href="<?= url('critique.php?id=' . (int) $c['id']) ?>"><?= e($c['titre']) ?></a></td>
            <td class="text-warning"><?= noteEtoiles((int) $c['note']) ?></td>
            <td><?= (int) $c['nb_likes'] ?></td>
            <td><?= e(date('d/m/Y', strtotime($c['date_creation']))) ?></td>
            <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="<?= url('critique_form.php?id=' . (int) $c['id']) ?>">Modifier</a>
                <form class="d-inline" method="post" action="<?= url('critique_delete.php') ?>" onsubmit="return confirm('Supprimer cette critique ?')">
                    <?= Auth::csrfField() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$mesCritiques): ?><tr><td colspan="5" class="text-center text-muted py-4">Tu n'as pas encore écrit de critique.</td></tr><?php endif; ?>
    </tbody>
</table>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
