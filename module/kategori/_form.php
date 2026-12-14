<?php
function validateKategori(array $in): array
{
    $data = ["nama" => trim($in["nama"] ?? "")];
    $errors = [];
    if ($data["nama"] === "") $errors["nama"] = "Nama kategori wajib diisi.";
    elseif (mb_strlen($data["nama"]) > 80) $errors["nama"] = "Maksimal 80 karakter.";
    return [$data, $errors];
}

function buildKategoriForm(array $values, array $errors, string $submit): Form
{
    $form = new Form("", $submit, url("kategori/index"));
    $form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "maxlength" => 80]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}
