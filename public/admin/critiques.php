<?php
require_once __DIR__ . '/../../src/bootstrap.php';
Auth::requireRole(Auth::ADMIN);

$modele = new Critique();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfCheck();
    $id = (int) ($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'epingler') {
        $modele->setPinned($id, (bool) ($_POST['valeur'] ?? 0));
        flash('success', 'Mise en avant mise à jour.');
    } elseif (($_POST['action'] ?? '') === 'supprimer') {
        $modele->delete($id);
        flash('success', 'Critique supprimée.');
    }
    redirect('admin/critiques.php');
}

$critiques = $modele->search('', 0, Auth::id());
$titrePage = 'Admin – Critiques';
include __DIR__ . '/../partials/header.php';
?>
<h1 class="mb-3">Gestion des critiques</h1>
<div class="table-responsive card shadow-sm"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Titre</th><th>Auteur</th><th>Likes</th><th>Date</th><th class="text-end">Actions</th></tr></thead><tbody>
<?php foreach ($critiques as $c): ?>
<tr>
    <td><?= $c['epingle'] ? '📌 ' : '' ?><a href="<?= url('critique.php?id=' . (int) $c['id']) ?>"><?= e($c['titre']) ?></a></td>
    <td><?= e($c['auteur']) ?></td><td><?= (int) $c['nb_likes'] ?></td>
    <td><?= e(date('d/m/Y', strtotime($c['date_creation']))) ?></td>
    <td class="text-end text-nowrap">
        <form class="d-inline" method="post"><?= Auth::csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><input type="hidden" name="action" value="epingler">
            <input type="hidden" name="valeur" value="<?= $c['epingle'] ? 0 : 1 ?>">
            <button class="btn btn-sm btn-outline-warning"><?= $c['epingle'] ? 'Désépingler' : 'Épingler' ?></button></form>
        <a class="btn btn-sm btn-outline-primary" href="<?= url('critique_form.php?id=' . (int) $c['id']) ?>">Modifier</a>
        <form class="d-inline" method="post" onsubmit="return confirm('Supprimer cette critique ?')"><?= Auth::csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><input type="hidden" name="action" value="supprimer">
            <button class="btn btn-sm btn-outline-danger">Supprimer</button></form>
    </td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
