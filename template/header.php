<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? "Aplikasi Modular") ?> | Aplikasi Modular</title>
<link rel="stylesheet" href="<?= url("assets/css/style.css") ?>">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <span class="brand-mark">&lt;/&gt;</span>
        <div>
            <h1>Aplikasi Modular PHP</h1>
            <p>Praktikum 11 &ndash; Autentikasi &amp; Manajemen Sesi</p>
        </div>
    </div>
</header>
<?php $isAuthPage = (($module ?? "") === "auth" && in_array($page ?? "", ["login", "register"], true)); ?>
<div class="layout<?= $isAuthPage ? " layout-auth" : "" ?>">
<?php if (!$isAuthPage) include __DIR__ . "/sidebar.php"; ?>
<main class="content">
<?php if (!empty($pageTitle) && !empty($found)): ?>
    <h2 class="page-title"><?= e($pageTitle) ?></h2>
<?php endif; ?>
<?php if ($flash = get_flash()): ?>
    <div class="alert alert-<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></div>
<?php endif; ?>
