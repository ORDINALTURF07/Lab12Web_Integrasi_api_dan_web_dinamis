<?php
if (Auth::check()) redirect("dashboard/index");

$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";
    $values = ["nama" => $nama, "email" => $email];

    if ($nama === "") $errors["nama"] = "Nama wajib diisi.";
    elseif (mb_strlen($nama) > 100) $errors["nama"] = "Nama maksimal 100 karakter.";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors["email"] = "Email tidak valid.";
    elseif (mb_strlen($email) > 120) $errors["email"] = "Email maksimal 120 karakter.";

    if (strlen($password) < 8) $errors["password"] = "Password minimal 8 karakter.";
    elseif ($password !== $konfirmasi) $errors["konfirmasi"] = "Konfirmasi password tidak sama.";

    if (!$errors) {
        try {
            if ($db->findUserByEmail($email)) {
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    set_flash("success", "Registrasi berhasil. Silakan login.");
                    redirect("auth/login");
                }
                $errors["nama"] = "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors["nama"] = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}

$form = new Form("", "Daftar", url("auth/login"));
$form->addField("nama", "Nama", "text", [], ["required" => true, "maxlength" => 100]);
$form->addField("email", "Email", "email", [], ["required" => true, "maxlength" => 120]);
$form->addField("password", "Password (min. 8 karakter)", "password", [], ["required" => true]);
$form->addField("konfirmasi", "Konfirmasi Password", "password", [], ["required" => true]);
$form->setValues($values);
$form->setErrors($errors);

echo '<div class="card">';
$form->displayForm();
echo '<p class="muted" style="margin-top:1rem"><a href="' . e(url("auth/login")) . '">Sudah punya akun? Login</a></p>';
echo '</div>';
