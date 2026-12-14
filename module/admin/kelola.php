<?php
// Hanya role admin; role lain mendapat halaman 403.
Auth::requireRole("admin");
$users = $db->getAllUsers();
?>
<div class="table-wrap">
<table class="table">
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td data-label="ID"><?= (int)$u["id"] ?></td>
            <td data-label="Nama"><?= e($u["nama"]) ?></td>
            <td data-label="Email"><?= e($u["email"]) ?></td>
            <td data-label="Role"><?= e($u["role"]) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
