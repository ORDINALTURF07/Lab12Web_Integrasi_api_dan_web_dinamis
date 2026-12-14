<?php
$active = $module ?? "";
$pg = $page ?? "";
$cls = fn($m, $p = null) => ($active === $m && ($p === null || $pg === $p)) ? "active" : "";
?>
<nav class="sidebar" aria-label="Menu utama">
<?php if (Auth::check()): ?>
    <p class="nav-heading">Akun</p>
    <a href="<?= url("dashboard/index") ?>" class="<?= $cls("dashboard") ?>">Dashboard</a>
    <a href="<?= url("profil/index") ?>" class="<?= $cls("profil") ?>">Profil</a>
    <a href="<?= url("admin/kelola") ?>" class="<?= $cls("admin") ?>">Kelola Pengguna</a>
    <p class="nav-heading">Artikel</p>
    <a href="<?= url("artikel/index") ?>" class="<?= ($active === "artikel" && !in_array($pg, ["tambah", "api-demo"], true)) ? "active" : "" ?>">Daftar Artikel</a>
    <a href="<?= url("artikel/tambah") ?>" class="<?= $cls("artikel", "tambah") ?>">Tambah Artikel</a>
    <a href="<?= url("artikel/api-demo") ?>" class="<?= $cls("artikel", "api-demo") ?>">Artikel via API</a>
    <p class="nav-heading">Kategori</p>
    <a href="<?= url("kategori/index") ?>" class="<?= ($active === "kategori" && $pg !== "tambah") ? "active" : "" ?>">Daftar Kategori</a>
    <a href="<?= url("kategori/tambah") ?>" class="<?= $cls("kategori", "tambah") ?>">Tambah Kategori</a>
    <p class="nav-heading">Sesi</p>
    <a href="<?= url("auth/logout") ?>" onclick="return confirm('Yakin ingin logout?');">Logout</a>
<?php else: ?>
    <p class="nav-heading">Akun</p>
    <a href="<?= url("auth/login") ?>" class="<?= $cls("auth", "login") ?>">Login</a>
    <a href="<?= url("auth/register") ?>" class="<?= $cls("auth", "register") ?>">Registrasi</a>
<?php endif; ?>
</nav>
