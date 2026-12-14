<?php
// Helper bersama untuk form tambah & ubah artikel.

function artikelStatusOptions(): array
{
    return ["draft" => "Draft", "publish" => "Publish"];
}

function kategoriOptions(array $kategori): array
{
    $opt = [];
    foreach ($kategori as $k) $opt[$k["id"]] = $k["nama"];
    return $opt;
}

function buildArtikelForm(array $kategori, array $values, array $errors, string $submit): Form
{
    $form = new Form("", $submit, url("artikel/index"));
    $form->addField("judul", "Judul", "text", [], [
        "required" => true, "placeholder" => "Judul artikel", "maxlength" => 200,
    ]);
    $form->addField("kategori_id", "Kategori", "select", kategoriOptions($kategori), [
        "placeholder" => "-- Tanpa kategori --",
    ]);
    $form->addField("status", "Status", "radio", artikelStatusOptions(), ["default" => "draft"]);
    $form->addField("tag", "Tag", "text", [], [
        "placeholder" => "php, oop, web (pisahkan dengan koma)", "maxlength" => 150,
    ]);
    $form->addField("isi", "Isi Artikel", "textarea", [], ["required" => true, "rows" => 8]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

/** Validasi sisi server. Mengembalikan [data bersih, daftar error]. */
function validateArtikel(array $in, array $kategori): array
{
    $data = [
        "judul"       => trim($in["judul"] ?? ""),
        "kategori_id" => trim($in["kategori_id"] ?? ""),
        "status"      => $in["status"] ?? "draft",
        "tag"         => trim($in["tag"] ?? ""),
        "isi"         => trim($in["isi"] ?? ""),
    ];
    $errors = [];

    if ($data["judul"] === "") $errors["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($data["judul"]) > 200) $errors["judul"] = "Judul maksimal 200 karakter.";

    if ($data["kategori_id"] !== "" && !array_key_exists($data["kategori_id"], kategoriOptions($kategori))) {
        $errors["kategori_id"] = "Kategori tidak valid.";
    }
    if (!array_key_exists($data["status"], artikelStatusOptions())) {
        $errors["status"] = "Status tidak valid.";
    }
    if (mb_strlen($data["tag"]) > 150) $errors["tag"] = "Tag maksimal 150 karakter.";
    if ($data["isi"] === "") $errors["isi"] = "Isi artikel wajib diisi.";

    return [$data, $errors];
}
