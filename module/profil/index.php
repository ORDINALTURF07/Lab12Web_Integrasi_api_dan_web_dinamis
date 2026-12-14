<?php $user = Auth::user(); ?>
<div class="card">
    <dl class="kv">
        <dt>ID</dt><dd><?= (int)$user["id"] ?></dd>
        <dt>Nama</dt><dd><?= e($user["nama"]) ?></dd>
        <dt>Email</dt><dd><?= e($user["email"]) ?></dd>
        <dt>Role</dt><dd><?= e($user["role"]) ?></dd>
    </dl>
</div>
