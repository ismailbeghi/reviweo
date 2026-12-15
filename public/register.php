<?php
require_once __DIR__ . '/../src/bootstrap.php';

if (Auth::check()) {
    redirect('index.php');
}

$erreurs = [];
$pseudo = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfCheck();
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $mdp    = $_POST['password'] ?? '';
    $mdp2   = $_POST['password2'] ?? '';

    if (mb_strlen($pseudo) < 3 || mb_strlen($pseudo) > 50) {
        $erreurs[] = 'Le pseudo doit faire entre 3 et 50 caractères.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Adresse email invalide.';
    }
    if (strlen($mdp) < 8) {
        $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
    }
    if ($mdp !== $mdp2) {
        $erreurs[] = 'Les mots de passe ne correspondent pas.';
    }

    $users = new User();
    if (!$erreurs && $users->exists($pseudo, $email)) {
        $erreurs[] = 'Ce pseudo ou cet email est déjà utilisé.';
    }

    if (!$erreurs) {
        $id = $users->create($pseudo, $email, $mdp); // rôle utilisateur par défaut
        Auth::login($users->findById($id));
        flash('success', 'Bienvenue sur Reviweo, ' . $pseudo . ' !');
        redirect('index.php');
    }
}

$titrePage = 'Inscription';
include __DIR__ . '/partials/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
<h1 class="mb-3">Inscription</h1>
<?php foreach ($erreurs as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="card card-body shadow-sm">
    <?= Auth::csrfField() ?>
    <div class="mb-3"><label class="form-label">Pseudo</label><input name="pseudo" class="form-control" required value="<?= e($pseudo) ?>"></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= e($email) ?>"></div>
    <div class="mb-3"><label class="form-label">Mot de passe (8 caractères min.)</label><input type="password" name="password" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Confirmer le mot de passe</label><input type="password" name="password2" class="form-control" required></div>
    <button class="btn btn-primary">Créer mon compte</button>
</form>
</div></div>
<?php include __DIR__ . '/partials/footer.php'; ?>
