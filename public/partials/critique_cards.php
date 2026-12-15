<?php
// Attend $critiques (liste). Utilisé par index.php ET par ajax/critiques.php.
if (!$critiques): ?>
    <div class="col-12"><div class="alert alert-info">Aucune critique ne correspond à ta recherche.</div></div>
<?php endif;
foreach ($critiques as $c): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm <?= $c['epingle'] ? 'border-warning' : '' ?>">
            <div class="card-body d-flex flex-column">
                <?php if ($c['epingle']): ?><span class="badge bg-warning text-dark mb-2 align-self-start">📌 Épinglée</span><?php endif; ?>
                <h5 class="card-title"><a class="stretched-link-off text-decoration-none" href="<?= url('critique.php?id=' . (int) $c['id']) ?>"><?= e($c['titre']) ?></a></h5>
                <div class="text-warning mb-1"><?= noteEtoiles((int) $c['note']) ?></div>
                <p class="card-text flex-grow-1"><?= e(mb_strimwidth($c['contenu'], 0, 140, '…')) ?></p>
                <?php if ($c['categories']): ?>
                    <div class="mb-2"><?php foreach (explode(', ', $c['categories']) as $cat): ?>
                        <span class="badge text-bg-secondary"><?= e($cat) ?></span>
                    <?php endforeach; ?></div>
                <?php endif; ?>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">par <?= e($c['auteur']) ?> · <?= e(date('d/m/Y', strtotime($c['date_creation']))) ?></small>
                    <?php include __DIR__ . '/like_button.php'; ?>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
