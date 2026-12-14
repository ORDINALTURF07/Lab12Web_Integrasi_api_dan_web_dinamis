<?php
require_once __DIR__ . "/_form.php";

$id = (int)($_GET["id"] ?? 0);
$artikel = $id > 0 ? $db->getArtikelById($id) : null;

if (!$artikel) {
    set_flash("danger", "Artikel tidak ditemukan.");
    redirect("artikel/index");
}

$kategori = $db->getAllKategori();
$values = $artikel;
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$values, $errors] = validateArtikel($_POST, $kategori);
    if (!$errors) {
        $db->updateArtikel($id, $values["judul"], (int)$values["kategori_id"], $values["status"], $values["tag"], $values["isi"]);
        set_flash("success", "Artikel berhasil diperbarui.");
        redirect("artikel/index");
    }
}

echo '<div class="card">';
buildArtikelForm($kategori, $values, $errors, "Simpan perubahan")->displayForm();
echo '</div>';
