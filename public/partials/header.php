<?php
// Variables attendues : $titrePage (string, optionnel)
$titrePage = $titrePage ?? 'Reviweo';
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(Auth::csrfToken()) ?>">
    <title><?= e($titrePage) ?> – Reviweo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url('index.php') ?>">🎬 Reviweo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= url('index.php') ?>">Critiques</a></li>
                <?php if (Auth::hasRole(Auth::CRITIQUE)): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('dashboard.php') ?>">Mon tableau de bord</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('critique_form.php') ?>">Écrire une critique</a></li>
                <?php endif; ?>
                <?php if (Auth::hasRole(Auth::ADMIN)): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Administration</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= url('admin/critiques.php') ?>">Critiques</a></li>
                            <li><a class="dropdown-item" href="<?= url('admin/users.php') ?>">Utilisateurs</a></li>
                            <li><a class="dropdown-item" href="<?= url('admin/categories.php') ?>">Catégories</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if ($user): ?>
                    <li class="nav-item"><span class="navbar-text me-3">
                        <?= e($user['pseudo']) ?>
                        <span class="badge bg-secondary"><?= ['Utilisateur', 'Critique', 'Admin'][$user['role']] ?></span>
                    </span></li>
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="<?= url('logout.php') ?>">Déconnexion</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('login.php') ?>">Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm" href="<?= url('register.php') ?>">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container pb-5">
<?php foreach (getFlashes() as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show">
        <?= e($f['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endforeach; ?>
