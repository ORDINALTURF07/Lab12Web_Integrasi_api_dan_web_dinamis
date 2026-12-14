<?php
require_once __DIR__ . "/_form.php";
$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$values, $errors] = validateKategori($_POST);
    if (!$errors) {
        try {
            $db->insertKategori($values["nama"]);
            set_flash("success", "Kategori berhasil ditambahkan.");
            redirect("kategori/index");
        } catch (mysqli_sql_exception $e) {
            $errors["nama"] = "Nama kategori sudah ada.";
        }
    }
}
echo '<div class="card">';
buildKategoriForm($values, $errors, "Simpan kategori")->displayForm();
echo '</div>';
