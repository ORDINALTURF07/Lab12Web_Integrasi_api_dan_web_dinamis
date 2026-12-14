<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") redirect("kategori/index");
$id = (int)($_POST["id"] ?? 0);
if ($id > 0 && $db->getKategoriById($id)) {
    $db->deleteKategori($id);
    set_flash("success", "Kategori berhasil dihapus.");
} else {
    set_flash("danger", "Kategori tidak ditemukan.");
}
redirect("kategori/index");
