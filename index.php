<?php
ob_start(); // buffer output agar header() / redirect tetap bisa dipakai di dalam modul
session_start();

// Nama folder project di htdocs (tanpa slash di akhir). Kosongkan jika di root domain.
define("BASE_URL", "/Lab12Web_Integrasi_API_Dan_Web_Dinamis");

require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// ---- Routing: ambil path dari URL ----
$uri  = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
$path = substr($uri, strlen(BASE_URL));
$path = preg_replace('#^/index\.php#', '', $path);
if (trim($path, "/") === "") $path = "/artikel/index";

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist halaman yang boleh diakses
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",

    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php",

    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",

    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",
];

$pageTitles = [
    "artikel/index" => "Daftar Artikel", "artikel/tambah" => "Tambah Artikel", "artikel/ubah" => "Ubah Artikel", "artikel/api-demo" => "Artikel via API (Fetch)",
    "kategori/index" => "Daftar Kategori", "kategori/tambah" => "Tambah Kategori", "kategori/ubah" => "Ubah Kategori",
    "auth/register" => "Registrasi", "auth/login" => "Login",
    "dashboard/index" => "Dashboard", "profil/index" => "Profil", "admin/kelola" => "Kelola Pengguna (Admin)",
];

// Halaman yang wajib login
$protectedRoutes = [
    "dashboard/index", "profil/index",
    "artikel/index", "artikel/tambah", "artikel/ubah", "artikel/hapus", "artikel/api-demo",
    "kategori/index", "kategori/tambah", "kategori/ubah", "kategori/hapus",
    "admin/kelola",
];

$found = isset($routes[$routeKey]);
$pageTitle = $pageTitles[$routeKey] ?? "Tidak ditemukan";

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Koneksi database (dipakai semua modul sebagai $db)
try {
    $db = new Database();
} catch (Throwable $e) {
    $cfg = require __DIR__ . "/config.php";
    http_response_code(500);
    exit("<h3>Koneksi database gagal</h3><p>Pastikan MySQL di XAMPP hidup, database <code>latihan_oop</code> sudah di-import, dan config.php benar.</p>"
        . (!empty($cfg["debug"]) ? "<pre>" . e($e->getMessage()) . "</pre>" : ""));
}

include __DIR__ . "/template/header.php";

if ($found) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<div class="empty-state"><p class="code-404">404</p><p>Modul atau halaman tidak ditemukan.</p>'
       . '<a class="btn btn-primary" href="' . e(url("artikel/index")) . '">Ke beranda</a></div>';
}

include __DIR__ . "/template/footer.php";
