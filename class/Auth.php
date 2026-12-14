<?php

class Auth
{
    // Apakah pengguna sudah login
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    // Data pengguna yang sedang login
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    // Wajib login, jika belum diarahkan ke halaman login
    public static function requireLogin()
    {
        if (!self::check()) {
            set_flash("danger", "Silakan login terlebih dahulu.");
            redirect("auth/login");
        }
    }

    // Wajib memiliki role tertentu
    public static function requireRole($role)
    {
        self::requireLogin();

        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            echo '<div class="empty-state"><p class="code-404">403</p>'
               . '<p>Anda tidak memiliki hak akses ke halaman ini.</p>'
               . '<a class="btn btn-primary" href="' . e(url("dashboard/index")) . '">Kembali ke dashboard</a></div>';
            include __DIR__ . "/../template/footer.php";
            exit;
        }
    }
}
