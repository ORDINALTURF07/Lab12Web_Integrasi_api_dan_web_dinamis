<?php
if (Auth::check()) redirect("dashboard/index");

$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $user = $db->findUserByEmail($email);
        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            // Jangan simpan password / hash ke session
            $_SESSION["user"] = [
                "id"    => (int)$user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"],
            ];
            redirect("dashboard/index");
        }
        $pesan = "Email atau password tidak sesuai.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}

if ($pesan) echo '<div class="alert alert-danger">' . e($pesan) . '</div>';

$form = new Form("", "Login");
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("password", "Password", "password", [], ["required" => true]);
$form->setValues(["email" => $email]);

echo '<div class="card">';
$form->displayForm();
echo '<p class="muted" style="margin-top:1rem"><a href="' . e(url("auth/register")) . '">Belum punya akun? Registrasi</a></p>';
echo '</div>';
