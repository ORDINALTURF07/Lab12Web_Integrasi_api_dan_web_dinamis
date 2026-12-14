<?php
// Halaman pemanggil API (Fetch/AJAX). Token CSRF dibuat sekali per session
// dan dikirim JavaScript lewat header X-CSRF-Token pada request tulis.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<div id="app-artikel"
     data-api="<?= e(url("api/artikel.php")) ?>"
     data-csrf="<?= e($_SESSION["csrf_token"]) ?>">

    <div class="card" style="margin-bottom:1.5rem">
        <h3 id="judul-form">Tambah Artikel (POST)</h3>
        <form id="form-artikel" class="form">
            <div class="form-group">
                <label for="judul">Judul <span class="req">*</span></label>
                <input type="text" id="judul" maxlength="200" required>
            </div>
            <div class="form-group">
                <label for="isi">Isi <span class="req">*</span></label>
                <textarea id="isi" required></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" id="btn-simpan" class="btn btn-primary">Simpan Artikel</button>
                <button type="button" id="btn-batal" class="btn btn-light" style="display:none">Batal ubah</button>
            </div>
        </form>
        <p id="pesan-api" class="muted" aria-live="polite" style="margin-top:.75rem"></p>
    </div>

    <h3>Daftar Artikel dari API (GET)</h3>
    <div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>
</div>
<script src="<?= e(url("assets/js/artikel-api.js")) ?>" defer></script>
