<?php $user = Auth::user(); ?>
<div class="card">
    <h3>Selamat datang, <?= e($user["nama"]) ?>.</h3>
    <dl class="kv">
        <dt>Email</dt><dd><?= e($user["email"]) ?></dd>
        <dt>Role</dt><dd><?= e($user["role"]) ?></dd>
    </dl>
    <p style="margin-top:1rem">
        <a class="btn btn-primary" href="<?= url("artikel/index") ?>">Kelola artikel</a>
        <a class="btn btn-light" href="<?= url("auth/logout") ?>" onclick="return confirm('Yakin ingin logout?');">Logout</a>
    </p>
</div>
