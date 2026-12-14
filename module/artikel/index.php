<?php
$daftar = $db->getAllArtikel();
?>
<div class="toolbar">
    <p class="muted"><?= count($daftar) ?> artikel tersimpan</p>
    <?php if (Auth::check()): ?>
    <a class="btn btn-primary" href="<?= url("artikel/tambah") ?>">Tambah artikel</a>
    <?php endif; ?>
</div>

<?php if (!$daftar): ?>
    <div class="empty-state">
        <h3>Belum ada artikel</h3>
        <p>Tulis artikel pertama Anda untuk mulai mengisi daftar ini.</p>
        <a class="btn btn-primary" href="<?= url("artikel/tambah") ?>">Tambah artikel</a>
    </div>
<?php else: ?>
<div class="table-wrap">
<table class="table">
    <thead>
        <tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><?php if (Auth::check()): ?><th class="col-action">Aksi</th><?php endif; ?></tr>
    </thead>
    <tbody>
    <?php foreach ($daftar as $a): ?>
        <tr>
            <td data-label="Judul"><strong><?= e($a["judul"]) ?></strong></td>
            <td data-label="Kategori"><?= $a["kategori"] ? e($a["kategori"]) : '<span class="muted">-</span>' ?></td>
            <td data-label="Status"><span class="badge badge-<?= e($a["status"]) ?>"><?= e(ucfirst($a["status"])) ?></span></td>
            <td data-label="Tag"><?= e($a["tag"] ?: "-") ?></td>
            <td data-label="Dibuat"><?= e(date("d M Y", strtotime($a["created_at"]))) ?></td>
            <?php if (Auth::check()): ?>
            <td class="col-action">
                <a class="btn btn-sm btn-light" href="<?= url("artikel/ubah?id=" . (int)$a["id"]) ?>">Ubah</a>
                <form method="post" action="<?= url("artikel/hapus") ?>" class="inline-form"
                      onsubmit="return confirm('Hapus artikel ini?');">
                    <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
