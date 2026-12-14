<?php
require_once __DIR__ . "/_form.php";
$id = (int)($_GET["id"] ?? 0);
$kategori = $id > 0 ? $db->getKategoriById($id) : null;
if (!$kategori) {
    set_flash("danger", "Kategori tidak ditemukan.");
    redirect("kategori/index");
}
$values = $kategori;
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$values, $errors] = validateKategori($_POST);
    if (!$errors) {
        try {
            $db->updateKategori($id, $values["nama"]);
            set_flash("success", "Kategori berhasil diperbarui.");
            redirect("kategori/index");
        } catch (mysqli_sql_exception $e) {
            $errors["nama"] = "Nama kategori sudah ada.";
        }
    }
}
echo '<div class="card">';
buildKategoriForm($values, $errors, "Simpan perubahan")->displayForm();
echo '</div>';
