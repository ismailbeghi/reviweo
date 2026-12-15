<?php
require_once __DIR__ . '/../src/bootstrap.php';

$c = (new Critique())->find((int) ($_GET['id'] ?? 0), Auth::id());
if ($c === null) {
    http_response_code(404);
    $titrePage = 'Introuvable';
    include __DIR__ . '/partials/header.php';
    echo '<div class="alert alert-danger">Cette critique n\'existe pas.</div>';
    include __DIR__ . '/partials/footer.php';
    exit;
}

// Droit de modifier : l'auteur ou un admin
$peutModifier = Auth::check() && (Auth::id() === (int) $c['id_user'] || Auth::hasRole(Auth::ADMIN));

$titrePage = $c['titre'];
include __DIR__ . '/partials/header.php';
?>
<article class="card shadow-sm">
    <div class="card-body p-4">
        <?php if ($c['epingle']): ?><span class="badge bg-warning text-dark mb-2">📌 Épinglée</span><?php endif; ?>
        <h1><?= e($c['titre']) ?></h1>
        <div class="text-warning fs-4"><?= noteEtoiles((int) $c['note']) ?> <small class="text-muted fs-6"><?= (int) $c['note'] ?>/5</small></div>
        <p class="text-muted">par <strong><?= e($c['auteur']) ?></strong> le <?= e(date('d/m/Y', strtotime($c['date_creation']))) ?></p>
        <?php if ($c['categories']): ?>
            <p><?php foreach (explode(', ', $c['categories']) as $cat): ?><span class="badge text-bg-secondary me-1"><?= e($cat) ?></span><?php endforeach; ?></p>
        <?php endif; ?>
        <hr>
        <div style="white-space: pre-line"><?= e($c['contenu']) ?></div>
        <hr>
        <div class="d-flex gap-2 align-items-center">
            <?php include __DIR__ . '/partials/like_button.php'; ?>
            <a class="btn btn-sm btn-outline-secondary" href="<?= url('index.php') ?>">← Retour</a>
            <?php if ($peutModifier): ?>
                <a class="btn btn-sm btn-outline-primary" href="<?= url('critique_form.php?id=' . (int) $c['id']) ?>">Modifier</a>
                <form method="post" action="<?= url('critique_delete.php') ?>" onsubmit="return confirm('Supprimer cette critique ?')">
                    <?= Auth::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</article>
<?php include __DIR__ . '/partials/footer.php'; ?>
