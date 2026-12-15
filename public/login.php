<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . "partials/header.php";
if (Auth::check()) {
    redirect('index.php');
}

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfCheck();
    $email = trim($_POST['email'] ?? '');
    $user  = (new User())->findByEmail($email);

    // password_verify compare le mot de passe saisi au hash stocké
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        Auth::login($user);
        flash('success', 'Content de te revoir, ' . $user['pseudo'] . ' !');
        redirect('index.php');
    }
    $erreur = 'Email ou mot de passe incorrect.'; // message volontairement vague
}

$titrePage = 'Connexion';
include __DIR__ . '/partials/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
<h1 class="mb-3">Connexion</h1>
<?php if ($erreur): ?><div class="alert alert-danger py-2"><?= e($erreur) ?></div><?php endif; ?>
<form method="post" class="card card-body shadow-sm">
    <?= Auth::csrfField() ?>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= e($email) ?>"></div>
    <div class="mb-3"><label class="form-label">Mot de passe</label><input type="password" name="password" class="form-control" required></div>
    <button class="btn btn-primary">Se connecter</button>
</form>
<p class="mt-3 text-center">Pas de compte ? <a href="<?= url('register.php') ?>">Inscris-toi</a></p>
</div></div>
<?php include __DIR__ . '/partials/footer.php'; ?>
