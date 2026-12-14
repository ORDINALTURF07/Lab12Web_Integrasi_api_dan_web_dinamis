<?php
require_once __DIR__ . "/_form.php";

$kategori = $db->getAllKategori();
$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$values, $errors] = validateArtikel($_POST, $kategori);
    if (!$errors) {
        $db->insertArtikel($values["judul"], (int)$values["kategori_id"], $values["status"], $values["tag"], $values["isi"]);
        set_flash("success", "Artikel berhasil ditambahkan.");
        redirect("artikel/index");
    }
}

echo '<div class="card">';
buildArtikelForm($kategori, $values, $errors, "Simpan artikel")->displayForm();
echo '</div>';
