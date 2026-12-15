<?php
require_once __DIR__ . '/../../src/bootstrap.php';
Auth::requireRole(Auth::ADMIN);

$modele = new User();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfCheck();
    $id = (int) ($_POST['id'] ?? 0);

    if ($id === Auth::id()) {
        flash('danger', 'Tu ne peux pas modifier ou supprimer ton propre compte ici.');
    } elseif (($_POST['action'] ?? '') === 'role') {
        $role = (int) ($_POST['role'] ?? 0);
        if (in_array($role, [Auth::UTILISATEUR, Auth::CRITIQUE, Auth::ADMIN], true)) {
            $modele->updateRole($id, $role);
            flash('success', 'Rôle mis à jour.');
        }
    } elseif (($_POST['action'] ?? '') === 'supprimer') {
        $modele->delete($id); // ses critiques et likes sont supprimés en cascade (ON DELETE CASCADE)
        flash('success', 'Utilisateur supprimé.');
    }
    redirect('admin/users.php');
}

$users = $modele->all();
$titrePage = 'Admin – Utilisateurs';
include __DIR__ . '/../partials/header.php';
?>
<h1 class="mb-3">Gestion des utilisateurs</h1>
<div class="table-responsive card shadow-sm"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Pseudo</th><th>Email</th><th>Critiques</th><th>Rôle</th><th class="text-end">Actions</th></tr></thead><tbody>
<?php foreach ($users as $u): $moi = (int) $u['id'] === Auth::id(); ?>
<tr>
    <td><?= e($u['pseudo']) ?> <?= $moi ? '<span class="badge bg-info">toi</span>' : '' ?></td>
    <td><?= e($u['email']) ?></td><td><?= (int) $u['nb_critiques'] ?></td>
    <td>
        <form method="post" class="d-flex gap-1"><?= Auth::csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>"><input type="hidden" name="action" value="role">
            <select name="role" class="form-select form-select-sm" <?= $moi ? 'disabled' : '' ?>>
                <?php foreach (['Utilisateur', 'Critique', 'Administrateur'] as $r => $label): ?>
                    <option value="<?= $r ?>" <?= (int) $u['role'] === $r ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-outline-primary" <?= $moi ? 'disabled' : '' ?>>OK</button>
        </form>
    </td>
    <td class="text-end">
        <?php if (!$moi): ?>
        <form class="d-inline" method="post" onsubmit="return confirm('Supprimer cet utilisateur et toutes ses critiques ?')"><?= Auth::csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>"><input type="hidden" name="action" value="supprimer">
            <button class="btn btn-sm btn-outline-danger">Supprimer</button></form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
