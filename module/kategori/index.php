<?php $daftar = $db->getAllKategori(); ?>
<div class="toolbar">
    <p class="muted"><?= count($daftar) ?> kategori</p>
    <?php if (Auth::check()): ?>
    <a class="btn btn-primary" href="<?= url("kategori/tambah") ?>">Tambah kategori</a>
    <?php endif; ?>
</div>
<?php if (!$daftar): ?>
    <div class="empty-state"><h3>Belum ada kategori</h3></div>
<?php else: ?>
<div class="table-wrap">
<table class="table">
    <thead><tr><th>Nama</th><th>Jumlah Artikel</th><?php if (Auth::check()): ?><th class="col-action">Aksi</th><?php endif; ?></tr></thead>
    <tbody>
    <?php foreach ($daftar as $k): ?>
        <tr>
            <td data-label="Nama"><strong><?= e($k["nama"]) ?></strong></td>
            <td data-label="Jumlah Artikel"><?= (int)$k["jumlah_artikel"] ?></td>
            <?php if (Auth::check()): ?>
            <td class="col-action">
                <a class="btn btn-sm btn-light" href="<?= url("kategori/ubah?id=" . (int)$k["id"]) ?>">Ubah</a>
                <form method="post" action="<?= url("kategori/hapus") ?>" class="inline-form"
                      onsubmit="return confirm('Hapus kategori ini?');">
                    <input type="hidden" name="id" value="<?= (int)$k["id"] ?>">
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
