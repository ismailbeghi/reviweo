<?php $connecte = Auth::check(); ?>
<button type="button"
        class="btn btn-sm btn-like <?= $c['liked'] ? 'btn-danger' : 'btn-outline-danger' ?>"
        data-id="<?= (int) $c['id'] ?>"
        data-url="<?= url('ajax/like.php') ?>"
        <?= $connecte ? '' : 'data-login="' . e(url('login.php')) . '"' ?>>
    ♥ <span class="count"><?= (int) $c['nb_likes'] ?></span>
</button>
