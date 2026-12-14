<?php
// Hapus hanya lewat POST agar tidak terpicu oleh link biasa.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("artikel/index");
}
$id = (int)($_POST["id"] ?? 0);
if ($id > 0 && $db->getArtikelById($id)) {
    $db->deleteArtikel($id);
    set_flash("success", "Artikel berhasil dihapus.");
} else {
    set_flash("danger", "Artikel tidak ditemukan.");
}
redirect("artikel/index");
